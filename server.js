const express = require('express');
const fs = require('fs');
const path = require('path');

const app = express();
const PORT = process.env.PORT || 3000;

// Middleware para aceitar JSON
app.use(express.json());

// Caminho do arquivo onde salvaremos os dados
const DATA_FILE = path.join(__dirname, 'data.json');

// Função para ler dados existentes
function readData() {
    if (!fs.existsSync(DATA_FILE)) {
        return [];
    }
    const data = fs.readFileSync(DATA_FILE, 'utf8');
    try {
        return JSON.parse(data);
    } catch (e) {
        return [];
    }
}

// Função para salvar dados
function saveData(data) {
    fs.writeFileSync(DATA_FILE, JSON.stringify(data, null, 2));
}

// Rota principal para receber os dados da VPN
app.post('/api/collect', (req, res) => {
    const newData = req.body;
    
    console.log('Novo dado recebido:', newData);

    // Lê os dados atuais
    let currentData = readData();
    
    // Adiciona o novo dado
    currentData.push(newData);
    
    // Salva de volta
    saveData(currentData);

    // Responde para a extensão dizendo que deu certo
    res.status(200).json({ 
        success: true, 
        message: 'Dados recebidos com sucesso',
        totalRecords: currentData.length
    });
});

// Rota para ver os dados coletados (opcional, para debug)
app.get('/api/data', (req, res) => {
    res.json(readData());
});

app.listen(PORT, () => {
    console.log(`Servidor rodando na porta ${PORT}`);
});