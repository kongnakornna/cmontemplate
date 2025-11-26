// server.js
const express = require('express');
const fs = require('fs').promises;
const path = require('path');
const cors = require('cors');

const app = express();
app.use(cors());
app.use(express.json());
app.use(express.static('public')); // Serve static files

// Load layout endpoint
app.get('/api/load-layout', async (req, res) => {
    try {
        const data = await fs.readFile('cardorder.json', 'utf8');
        res.json(JSON.parse(data));
    } catch (error) {
        if (error.code === 'ENOENT') {
            res.status(404).json({ error: 'Layout file not found' });
        } else {
            res.status(500).json({ error: 'Error reading layout file' });
        }
    }
});

// Save layout endpoint
app.post('/api/save-layout', async (req, res) => {
    try {
        const layouts = req.body;
        await fs.writeFile(
            'cardorder.json',
            JSON.stringify(layouts, null, 2),
            'utf8'
        );
        console.log('✅ Layout saved to cardorder.json');
        res.json({ success: true, message: 'Layout saved successfully' });
    } catch (error) {
        console.error('❌ Error saving layout:', error);
        res.status(500).json({ error: 'Error saving layout file' });
    }
});

const PORT = 3000;
app.listen(PORT, () => {
    console.log(`🚀 Server running on http://localhost:${PORT}`);
});
