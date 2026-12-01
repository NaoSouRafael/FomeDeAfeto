<?php
session_start();
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';

    if (!$email || empty($senha)) {
        echo "<script>alert('Preencha e-mail e senha.'); window.history.back();</script>";
        exit;
    }

    try {
        $stmt = $pdo->prepare("SELECT id, nome, senha, tipo FROM usuarios WHERE email = :email LIMIT 1");
        $stmt->execute([':email' => $email]);
        $usuario = $stmt->fetch();

        if ($usuario && password_verify($senha, $usuario['senha'])) {
            $_SESSION['usuario_id']   = $usuario['id'];
            $_SESSION['usuario_nome'] = $usuario['nome'];
            $_SESSION['usuario_tipo'] = $usuario['tipo'];

            header('Location: index.php');
            exit;
        } else {
            echo "<script>alert('E-mail ou senha incorretos.'); window.history.back();</script>";
            exit;
        }
    } catch (PDOException $e) {
        die("Erro no login: " . $e->getMessage());
    }
}