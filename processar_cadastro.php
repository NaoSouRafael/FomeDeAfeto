<?php
session_start();
require_once 'banco/conexao.php';

function perfilParaBase64($tmp_name, $mime) {
    switch ($mime) {
        case 'image/jpeg': $img = @imagecreatefromjpeg($tmp_name); break;
        case 'image/png':  $img = @imagecreatefrompng($tmp_name); break;
        case 'image/webp': $img = @imagecreatefromwebp($tmp_name); break;
        default: return false;
    }
    if (!$img) return false;

    $largura_orig = imagesx($img);
    $altura_orig  = imagesy($img);
    $largura_max  = 500;

    if ($largura_orig > $largura_max) {
        $nova_largura = $largura_max;
        $nova_altura  = (int) round(($altura_orig * $nova_largura) / $largura_orig);
        $img_redim    = imagecreatetruecolor($nova_largura, $nova_altura);
        imagecopyresampled($img_redim, $img, 0, 0, 0, 0, $nova_largura, $nova_altura, $largura_orig, $altura_orig);
        imagedestroy($img);
        $img = $img_redim;
    }

    ob_start();
    imagejpeg($img, null, 75);
    $dados_binarios = ob_get_clean();
    imagedestroy($img);

    return 'data:image/jpeg;base64,' . base64_encode($dados_binarios);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tipo_raw      = $_POST['tipo_usuario'] ?? 'comum';
    $tipo          = in_array($tipo_raw, ['comum', 'ong', 'adm']) ? $tipo_raw : 'comum';

    $email         = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha_pura    = $_POST['senha'] ?? '';
    $nome          = trim($_POST['nome'] ?? '');

    $telefone      = !empty(trim($_POST['telefone'] ?? '')) ? trim($_POST['telefone']) : null;
    $cnpj          = !empty(trim($_POST['cnpj'] ?? '')) ? trim($_POST['cnpj']) : null;
    $chave_pix     = !empty(trim($_POST['chave_pix'] ?? '')) ? trim($_POST['chave_pix']) : null;
    $redes_sociais = !empty(trim($_POST['redes_sociais'] ?? '')) ? trim($_POST['redes_sociais']) : null;

    $pref_especie  = !empty($_POST['pref_especie']) ? $_POST['pref_especie'] : null;
    $pref_porte    = !empty($_POST['pref_porte']) ? $_POST['pref_porte'] : null;
    $pref_raca     = !empty(trim($_POST['pref_raca'] ?? '')) ? trim($_POST['pref_raca']) : null;
    $pref_cor      = !empty(trim($_POST['pref_cor'] ?? '')) ? trim($_POST['pref_cor']) : null;

    if (!$email || empty($senha_pura) || empty($nome)) {
        echo "<script>alert('Por favor, preencha todos os campos obrigatórios com um e-mail válido.'); window.history.back();</script>";
        exit;
    }

    $senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

    $foto_url = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto']['tmp_name'];
        $info_img = @getimagesize($tmp_name);

        if ($info_img !== false) {
            if (function_exists('imagecreatefromjpeg')) {
                $foto_url = perfilParaBase64($tmp_name, $info_img['mime']);
            }
            if (!$foto_url) {
                $binario  = file_get_contents($tmp_name);
                $foto_url = 'data:' . $info_img['mime'] . ';base64,' . base64_encode($binario);
            }
        } else {
            echo "<script>alert('Formato de imagem inválido. Envie JPG, PNG ou WEBP.'); window.history.back();</script>";
            exit;
        }
    }

    try {
        $sql = "INSERT INTO usuarios (
                    nome, email, senha, telefone, tipo, cnpj, chave_pix, 
                    redes_sociais, foto_url, pref_especie, pref_porte, pref_raca, pref_cor
                ) VALUES (
                    :nome, :email, :senha, :telefone, :tipo, :cnpj, :chave_pix, 
                    :redes_sociais, :foto_url, :pref_especie, :pref_porte, :pref_raca, :pref_cor
                )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':nome'          => $nome,
            ':email'         => $email,
            ':senha'         => $senha_hash,
            ':telefone'      => $telefone,
            ':tipo'          => $tipo,
            ':cnpj'          => $cnpj,
            ':chave_pix'     => $chave_pix,
            ':redes_sociais' => $redes_sociais,
            ':foto_url'      => $foto_url,
            ':pref_especie'  => $pref_especie,
            ':pref_porte'    => $pref_porte,
            ':pref_raca'     => $pref_raca,
            ':pref_cor'      => $pref_cor
        ]);

        $_SESSION['usuario_id']   = $pdo->lastInsertId();
        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_tipo'] = $tipo;
        $_SESSION['usuario_foto'] = $foto_url ?? '';

        echo "<script>
                alert('Cadastro efetuado com sucesso! Bem-vindo(a), " . addslashes($nome) . "!');
                window.location.href = 'index.php';
              </script>";
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "<script>alert('Este e-mail já está cadastrado no sistema.'); window.history.back();</script>";
        } else {
            echo "<script>alert('Erro ao gravar no banco: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        }
        exit;
    }
} else {
    header('Location: cadastroPessoas.html');
    exit;
}