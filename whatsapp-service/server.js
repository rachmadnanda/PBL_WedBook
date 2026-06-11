const cors = require('cors');
const express = require('express');
const qrcodeTerminal = require('qrcode-terminal');
const { Client, LocalAuth } = require('whatsapp-web.js');

const app = express();
const port = Number(process.env.PORT || 3001);
const delayMs = Number(process.env.WA_SEND_DELAY_MS || 2500);

let clientReady = false;
let status = 'starting';
let lastQr = null;

app.use(cors());
app.use(express.json({ limit: '2mb' }));

function sleep(ms) {
  return new Promise((resolve) => setTimeout(resolve, ms));
}

function normalizePhone(phone) {
  const digits = String(phone || '').replace(/\D/g, '');

  if (!digits) return null;
  if (digits.startsWith('0')) return `62${digits.slice(1)}`;
  if (digits.startsWith('8')) return `62${digits}`;

  return digits;
}

function chatIdFor(phone) {
  const normalized = normalizePhone(phone);
  return normalized ? `${normalized}@c.us` : null;
}

const client = new Client({
  authStrategy: new LocalAuth({
    clientId: 'wedbook',
    dataPath: './sessions',
  }),
  puppeteer: {
    executablePath: 'C:\\Program Files\\Google\\Chrome\\Application\\chrome.exe',
    headless: false,
    args: ['--no-sandbox', '--disable-setuid-sandbox'],
  },
});

client.on('qr', (qr) => {
  lastQr = qr;
  clientReady = false;
  status = 'qr_required';
  console.log('\nScan QR ini dengan WhatsApp di HP:');
  qrcodeTerminal.generate(qr, { small: true });
});

client.on('authenticated', () => {
  status = 'authenticated';
  console.log('WhatsApp authenticated.');
});

client.on('ready', () => {
  clientReady = true;
  status = 'connected';
  console.log(`WhatsApp service siap di http://127.0.0.1:${port}`);
});

client.on('auth_failure', (message) => {
  clientReady = false;
  status = 'auth_failure';
  console.error('WhatsApp auth failure:', message);
});

client.on('disconnected', (reason) => {
  clientReady = false;
  status = 'disconnected';
  console.error('WhatsApp disconnected:', reason);
});

app.get('/health', (req, res) => {
  res.json({
    ok: clientReady,
    status,
    qr_required: status === 'qr_required',
  });
});

app.get('/qr', (req, res) => {
  res.json({
    status,
    qr: lastQr,
  });
});

app.post('/send-bulk', async (req, res) => {
  if (!clientReady) {
    return res.status(503).json({
      success: false,
      message: 'WhatsApp belum terhubung. Jalankan service dan scan QR lebih dulu.',
      sent: [],
      failed: [],
    });
  }

  const guests = Array.isArray(req.body.guests) ? req.body.guests : [];
  const sent = [];
  const failed = [];

  for (const guest of guests) {
    const chatId = chatIdFor(guest.phone);

    if (!chatId || !guest.message) {
      failed.push({
        guest_id: guest.guest_id,
        phone: guest.phone,
        error: 'Nomor atau pesan tidak valid.',
      });
      continue;
    }

    try {
      await client.sendMessage(chatId, guest.message);
      sent.push({
        guest_id: guest.guest_id,
        phone: guest.phone,
      });
      await sleep(delayMs);
    } catch (error) {
      failed.push({
        guest_id: guest.guest_id,
        phone: guest.phone,
        error: error.message || 'Gagal mengirim pesan.',
      });
    }
  }

  res.json({
    success: true,
    sent,
    failed,
  });
});

app.listen(port, () => {
  console.log(`WhatsApp bridge berjalan di http://127.0.0.1:${port}`);
});

client.initialize().catch((error) => {
  clientReady = false;
  status = 'failed';
  console.error('Gagal menjalankan WhatsApp service:', error);
});
