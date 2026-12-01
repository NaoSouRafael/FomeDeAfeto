<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'banco/conexao.php';

$usuario_id = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
if ($usuario_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Faça login para usar o chat.']);
    exit;
}

$acao = $_REQUEST['acao'] ?? '';

if ($acao === 'notificacoes') {
    try {
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM mensagens WHERE destinatario_id = :id AND lida = 0");
        $stmt->execute([':id' => $usuario_id]);
        echo json_encode([
            'sucesso'   => true,
            'nao_lidas' => (int)$stmt->fetchColumn()
        ]);
        exit;
    } catch (PDOException $e) {
        echo json_encode(['sucesso' => false, 'nao_lidas' => 0]);
        exit;
    }
}

if ($acao === 'enviar' && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $animal_id       = isset($_POST['animal_id']) ? (int)$_POST['animal_id'] : 0;
    $destinatario_id = isset($_POST['destinatario_id']) ? (int)$_POST['destinatario_id'] : 0;
    $texto           = trim($_POST['mensagem'] ?? '');

    if ($animal_id <= 0 || $destinatario_id <= 0 || $texto === '') {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Digite uma mensagem antes de enviar.']);
        exit;
    }

    if ($destinatario_id === $usuario_id) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Você não pode enviar mensagens para si mesmo.']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO mensagens (animal_id, remetente_id, destinatario_id, mensagem) VALUES (:animal, :rem, :dest, :msg)");
        $stmt->execute([
            ':animal' => $animal_id,
            ':rem'    => $usuario_id,
            ':dest'   => $destinatario_id,
            ':msg'    => $texto
        ]);

        echo json_encode(['sucesso' => true]);
        exit;
    } catch (PDOException $e) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'Erro ao enviar: ' . $e->getMessage()]);
        exit;
    }
}

if ($acao === 'listar') {
    $animal_id  = isset($_GET['animal_id']) ? (int)$_GET['animal_id'] : 0;
    $contato_id = isset($_GET['contato_id']) ? (int)$_GET['contato_id'] : 0;

    if ($animal_id <= 0 || $contato_id <= 0) {
        echo json_encode(['sucesso' => false, 'mensagens' => []]);
        exit;
    }

    try {
        $upd = $pdo->prepare("UPDATE mensagens SET lida = 1 WHERE animal_id = :animal AND remetente_id = :contato AND destinatario_id = :eu AND lida = 0");
        $upd->execute([
            ':animal'  => $animal_id,
            ':contato' => $contato_id,
            ':eu'      => $usuario_id
        ]);

        $sql = "SELECT id, remetente_id, mensagem, DATE_FORMAT(criado_em, '%d/%m %H:%i') AS hora
                FROM mensagens
                WHERE animal_id = :animal
                  AND ((remetente_id = :eu1 AND destinatario_id = :contato1)
                    OR (remetente_id = :contato2 AND destinatario_id = :eu2))
                ORDER BY id ASC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':animal'   => $animal_id,
            ':eu1'      => $usuario_id,
            ':contato1' => $contato_id,
            ':contato2' => $contato_id,
            ':eu2'      => $usuario_id
        ]);

        echo json_encode([
            'sucesso'   => true,
            'meu_id'    => $usuario_id,
            'mensagens' => $stmt->fetchAll()
        ]);
        exit;
    } catch (PDOException $e) {
        echo json_encode(['sucesso' => false, 'mensagem' => $e->getMessage()]);
        exit;
    }
}

echo json_encode(['sucesso' => false, 'mensagem' => 'Ação inválida.']);