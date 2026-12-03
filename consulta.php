<?php
header("Access-Control-Allow-Origin: *");
header("Content-Type: application/json; charset=UTF-8");

$jsonFile = 'usuarios.json';

if (!file_exists($jsonFile)) {
    http_response_code(500);
    echo "API FEITA POR ELITEXSPAM\n\n" . json_encode(["erro" => "Arquivo usuarios.json nao encontrado"], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$jsonData = file_get_contents($jsonFile);
$usuarios = json_decode($jsonData, true);

if (!is_array($usuarios)) {
    http_response_code(500);
    echo "API FEITA POR ELITEXSPAM\n\n" . json_encode(["erro" => "Erro ao ler o arquivo JSON"], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

$resultados = array_filter($usuarios, function ($user) {
    if (isset($_GET['cpf']) && $_GET['cpf'] !== '') {
        $cpfLimpo = preg_replace('/[^0-9]/', '', $_GET['cpf']);
        if ((string)$user['id'] !== $cpfLimpo) return false;
    }

    if (isset($_GET['nome']) && $_GET['nome'] !== '') {
        if (stripos($user['nome'], $_GET['nome']) === false) return false;
    }

    if (isset($_GET['telefone']) && $_GET['telefone'] !== '') {
        if (strpos((string)$user['telefone'], $_GET['telefone']) === false) return false;
    }

    if (isset($_GET['username']) && $_GET['username'] !== '') {
        if (stripos((string)$user['username'], $_GET['username']) === false) return false;
    }

    if (isset($_GET['email']) && $_GET['email'] !== '') {
        if ($user['email'] === 'NULL' || stripos($user['email'], $_GET['email']) === false) return false;
    }

    if (isset($_GET['tipo']) && $_GET['tipo'] !== '') {
        if ($user['tipo'] != $_GET['tipo']) return false;
    }

    if (isset($_GET['data_nascimento']) && $_GET['data_nascimento'] !== '') {
        if ($user['data_nascimento'] !== $_GET['data_nascimento']) return false;
    }

    return true;
});

$listaFinal = array_values($resultados);

echo "API FEITA POR ELITEXSPAM\n\n";
echo json_encode($listaFinal, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
