const express = require('express');
const { createServer } = require('http');
const { Server } = require('socket.io');
const cors = require('cors');
const makeWASocket = require('@whiskeysockets/baileys').default;
const { useMultiFileAuthState, DisconnectReason, fetchLatestBaileysVersion } = require('@whiskeysockets/baileys');
const pino = require('pino');
const QRCode = require('qrcode');
const path = require('path');
const fs = require('fs');

const app = express();
const httpServer = createServer(app);
const io = new Server(httpServer, {
    cors: {
        origin: "*",
        methods: ["GET", "POST"]
    },
    pingTimeout: 60000,   // Increase timeout for flaky environments
    pingInterval: 25000,
    allowEIO3: true       // Compatibility
});

app.use(cors());
app.use(express.json());

const PORT = process.env.PORT || 3989;
const AUTH_DIR = path.resolve(__dirname, 'auth_info');

// State variables
let sock = null;
let connectionStatus = 'disconnected';
let connectedNumber = null;
let currentQR = null;
let isConnecting = false;

// Logger
const logger = pino({ level: 'silent' });

// Ensure auth directory exists
if (!fs.existsSync(AUTH_DIR)) {
    fs.mkdirSync(AUTH_DIR, { recursive: true });
}

// Initialize WhatsApp connection
async function connectToWhatsApp() {
    if (isConnecting) {
        console.log('Already connecting...');
        return;
    }

    isConnecting = true;
    currentQR = null;

    try {
        const { state, saveCreds } = await useMultiFileAuthState(AUTH_DIR);
        const { version } = await fetchLatestBaileysVersion();

        sock = makeWASocket({
            version,
            auth: state,
            printQRInTerminal: true,
            logger,
            browser: ['LKD WhatsApp Gateway', 'Chrome', '120.0.0'],
        });

        sock.ev.on('creds.update', saveCreds);

        sock.ev.on('connection.update', async (update) => {
            const { connection, lastDisconnect, qr } = update;

            if (qr) {
                // Generate QR code as data URL
                currentQR = await QRCode.toDataURL(qr);
                connectionStatus = 'waiting_qr';
                io.emit('qr', currentQR);
                io.emit('status', { status: connectionStatus, number: null });
                console.log('QR Code generated - scan with WhatsApp');
            }

            if (connection === 'close') {
                const shouldReconnect = lastDisconnect?.error?.output?.statusCode !== DisconnectReason.loggedOut;
                console.log('Connection closed. Reconnect:', shouldReconnect);

                connectionStatus = 'disconnected';
                connectedNumber = null;
                currentQR = null;
                isConnecting = false;

                io.emit('status', { status: connectionStatus, number: null });

                if (shouldReconnect) {
                    setTimeout(() => connectToWhatsApp(), 3000);
                } else {
                    // Clear auth info if logged out
                    if (fs.existsSync(AUTH_DIR)) {
                        fs.rmSync(AUTH_DIR, { recursive: true, force: true });
                        fs.mkdirSync(AUTH_DIR, { recursive: true });
                    }
                }
            }

            if (connection === 'open') {
                console.log('WhatsApp connected!');
                connectionStatus = 'connected';
                currentQR = null;
                isConnecting = false;

                // Get connected number
                if (sock.user) {
                    connectedNumber = sock.user.id.split(':')[0];
                    console.log('Connected as:', connectedNumber);
                }

                io.emit('status', { status: connectionStatus, number: connectedNumber });
            }
        });

    } catch (error) {
        console.error('Connection error:', error);
        isConnecting = false;
        connectionStatus = 'error';
        io.emit('status', { status: 'error', error: error.message });
    }
}

// Socket.IO connections
io.on('connection', (socket) => {
    console.log('Client connected:', socket.id);

    // Send current status immediately
    socket.emit('status', { status: connectionStatus, number: connectedNumber });

    // Send QR if available
    if (currentQR && connectionStatus === 'waiting_qr') {
        socket.emit('qr', currentQR);
    }

    socket.on('request_connect', () => {
        console.log('Connect request received');
        if (connectionStatus === 'disconnected' || connectionStatus === 'error') {
            connectToWhatsApp();
        } else if (currentQR) {
            socket.emit('qr', currentQR);
        }
    });

    socket.on('request_disconnect', async () => {
        console.log('Disconnect request received');
        if (sock) {
            await sock.logout();
            sock = null;
            connectionStatus = 'disconnected';
            connectedNumber = null;
            currentQR = null;
            io.emit('status', { status: connectionStatus, number: null });
        }
    });

    socket.on('disconnect', () => {
        console.log('Client disconnected:', socket.id);
    });
});

// REST API Endpoints

// Get status
app.get('/status', (req, res) => {
    res.json({
        status: connectionStatus,
        number: connectedNumber,
        hasQR: currentQR !== null
    });
});

// Get QR code
app.get('/qr', (req, res) => {
    if (currentQR) {
        res.json({ qr: currentQR });
    } else {
        res.status(404).json({ error: 'No QR code available' });
    }
});

// Request connection
app.post('/connect', async (req, res) => {
    if (connectionStatus === 'connected') {
        return res.json({ success: true, message: 'Already connected', number: connectedNumber });
    }

    if (connectionStatus === 'disconnected' || connectionStatus === 'error') {
        connectToWhatsApp();
        return res.json({ success: true, message: 'Connection initiated' });
    }

    res.json({ success: true, message: 'Connection in progress' });
});

// Disconnect
app.post('/disconnect', async (req, res) => {
    if (sock) {
        try {
            await sock.logout();
            sock = null;
            connectionStatus = 'disconnected';
            connectedNumber = null;
            currentQR = null;
            io.emit('status', { status: connectionStatus, number: null });
            res.json({ success: true, message: 'Disconnected successfully' });
        } catch (error) {
            res.status(500).json({ success: false, error: error.message });
        }
    } else {
        res.json({ success: true, message: 'Already disconnected' });
    }
});

// Send message
app.post('/send', async (req, res) => {
    const { number, message } = req.body;

    if (!number || !message) {
        return res.status(400).json({ success: false, error: 'Number and message are required' });
    }

    if (connectionStatus !== 'connected' || !sock) {
        return res.status(400).json({ success: false, error: 'WhatsApp not connected' });
    }

    try {
        // Format number - remove any non-digit characters and add @s.whatsapp.net
        let formattedNumber = number.replace(/\D/g, '');

        // Handle Indonesian numbers starting with 0
        if (formattedNumber.startsWith('0')) {
            formattedNumber = '62' + formattedNumber.substring(1);
        }

        // Add WhatsApp suffix
        const jid = formattedNumber + '@s.whatsapp.net';

        await sock.sendMessage(jid, { text: message });

        console.log(`Message sent to ${formattedNumber}`);
        res.json({ success: true, message: 'Message sent successfully', to: formattedNumber });
    } catch (error) {
        console.error('Send message error:', error);
        res.status(500).json({ success: false, error: error.message });
    }
});

// Health check
app.get('/health', (req, res) => {
    res.json({ status: 'ok', timestamp: new Date().toISOString() });
});

// Start server
httpServer.listen(PORT, () => {
    console.log(`\n🚀 WhatsApp Gateway Server running on port ${PORT}`);
    console.log(`   Health check: http://localhost:${PORT}/health`);
    console.log(`   Status: http://localhost:${PORT}/status\n`);

    // Auto-connect if auth exists
    if (fs.existsSync(path.join(AUTH_DIR, 'creds.json'))) {
        console.log('Found existing session, auto-connecting...');
        connectToWhatsApp();
    }
});
