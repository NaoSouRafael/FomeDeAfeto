<?php
session_start();
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$usuario_id   = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
$usuario_tipo = $_SESSION['usuario_tipo'] ?? '';
$animal_id    = isset($_POST['animal_id']) ? (int)$_POST['animal_id'] : 0;
$origem       = $_POST['origem'] ?? 'index.php';

// Garante redirecionamento seguro apenas para páginas internas
$paginas_permitidas = ['index.php', 'perfil_ong.php', 'admin.php'];
$pagina_base = strtok($origem, '?');
if (!in_array($pagina_base, $paginas_permitidas)) {
    $origem = 'index.php';
}

if ($usuario_id <= 0 || $animal_id <= 0) {
    echo "<script>alert('Ação não autorizada.'); window.location.href = '$origem';</script>";
    exit;
}

try {
    // Busca o dono atual da postagem
    $stmt = $pdo->prepare("SELECT cadastrado_por FROM animais WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $animal_id]);
    $animal = $stmt->fetch();

    if (!$animal) {
        echo "<script>alert('Animal não encontrado.'); window.location.href = '$origem';</script>";
        exit;
    }

    $dono_id = (int)($animal['cadastrado_por'] ?? 0);

    // Permite exclusão se for ADM ou se for o próprio autor da postagem
    if ($usuario_tipo === 'adm' || $dono_id === $usuario_id) {
        $del = $pdo->prepare("DELETE FROM animais WHERE id = :id");
        $del->execute([':id' => $animal_id]);

        echo "<script>alert('Postagem removida com sucesso!'); window.location.href = '$origem';</script>";
        exit;
    } else {
        echo "<script>alert('Você só pode excluir animais cadastrados por você.'); window.location.href = '$origem';</script>";
        exit;
    }

} catch (PDOException $e) {
    echo "<script>alert('Erro ao excluir: " . addslashes($e->getMessage()) . "'); window.location.href = '$origem';</script>";
    exit;
}