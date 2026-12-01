<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método inválido.']);
    exit;
}

$usuario_id    = isset($_SESSION['usuario_id']) && (int)$_SESSION['usuario_id'] > 0 ? (int)$_SESSION['usuario_id'] : null;
$nome_contato  = $usuario_id ? ($_SESSION['usuario_nome'] ?? 'Usuário Logado') : trim($_POST['nome_contato'] ?? 'Visitante');
$pagina_origem = trim($_POST['pagina_origem'] ?? 'index.php');
$tipo_problema = trim($_POST['tipo_problema'] ?? '');
$descricao     = trim($_POST['descricao'] ?? '');

if ($tipo_problema === '' || $descricao === '') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Selecione o tipo de problema e escreva a descrição.']);
    exit;
}

try {
    $sql = "INSERT INTO relatos (usuario_id, nome_contato, pagina_origem, tipo_problema, descricao)
            VALUES (:uid, :nome, :pagina, :tipo, :desc)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':uid'    => $usuario_id,
        ':nome'   => mb_substr($nome_contato, 0, 120),
        ':pagina' => mb_substr($pagina_origem, 0, 255),
        ':tipo'   => mb_substr($tipo_problema, 0, 80),
        ':desc'   => $descricao
    ]);

    echo json_encode(['sucesso' => true, 'mensagem' => 'Relato enviado! Os administradores já foram notificados.']);
    exit;
} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao registrar relato: ' . $e->getMessage()]);
    exit;
}