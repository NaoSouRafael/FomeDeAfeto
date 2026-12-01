<?php
session_start();
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: cadastroAnimais.html');
    exit;
}

$usuario_id = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
if ($usuario_id <= 0) {
    echo "<script>alert('Você precisa estar logado para cadastrar um animal.'); window.location.href = 'index.php';</script>";
    exit;
}

$nome             = trim($_POST['nome_pet'] ?? '');
$especie          = trim($_POST['especie'] ?? '');
$raca             = !empty(trim($_POST['raca'] ?? '')) ? trim($_POST['raca']) : null;
$sexo             = trim($_POST['sexo'] ?? '');
$porte            = trim($_POST['porte'] ?? '');
$idade_aproximada = trim($_POST['idade_aproximada'] ?? '');
$cor              = trim($_POST['cor'] ?? '');
$descricao        = trim($_POST['descricao'] ?? '');

$castrado               = isset($_POST['castrado']) ? 1 : 0;
$vacinado               = isset($_POST['vacinado']) ? 1 : 0;
$desvermifugado         = isset($_POST['desvermifugado']) ? 1 : 0;
$necessidades_especiais = isset($_POST['necessidades_especiais']) ? 1 : 0;
$detalhe_especial       = ($necessidades_especiais && !empty(trim($_POST['detalhe_especial'] ?? '')))
                            ? trim($_POST['detalhe_especial'])
                            : null;

if ($nome === '' || $especie === '' || $sexo === '' || $porte === '' || $idade_aproximada === '' || $cor === '' || $descricao === '') {
    echo "<script>alert('Por favor, preencha todos os campos obrigatórios.'); window.history.back();</script>";
    exit;
}

function fotoAnimalParaBase64($tmp_name, $mime) {
    switch ($mime) {
        case 'image/jpeg': $img = @imagecreatefromjpeg($tmp_name); break;
        case 'image/png':  $img = @imagecreatefrompng($tmp_name); break;
        case 'image/webp': $img = @imagecreatefromwebp($tmp_name); break;
        default: return false;
    }
    if (!$img) return false;

    $largura_orig = imagesx($img);
    $altura_orig  = imagesy($img);
    $largura_max  = 1000;

    if ($largura_orig > $largura_max) {
        $nova_largura = $largura_max;
        $nova_altura  = (int) round(($altura_orig * $nova_largura) / $largura_orig);
        $img_redim    = imagecreatetruecolor($nova_largura, $nova_altura);
        imagecopyresampled($img_redim, $img, 0, 0, 0, 0, $nova_largura, $nova_altura, $largura_orig, $altura_orig);
        imagedestroy($img);
        $img = $img_redim;
    }

    ob_start();
    imagejpeg($img, null, 80);
    $dados_binarios = ob_get_clean();
    imagedestroy($img);

    return 'data:image/jpeg;base64,' . base64_encode($dados_binarios);
}

$fotos_salvas = [];

if (isset($_FILES['fotos']) && is_array($_FILES['fotos']['tmp_name'])) {
    foreach ($_FILES['fotos']['tmp_name'] as $idx => $tmp_name) {
        if (count($fotos_salvas) >= 5) {
            break;
        }
        if ($_FILES['fotos']['error'][$idx] === UPLOAD_ERR_OK && is_uploaded_file($tmp_name)) {
            $info_img = @getimagesize($tmp_name);
            if ($info_img === false) {
                echo "<script>alert('Um dos arquivos enviados não é uma imagem válida (use JPG, PNG ou WEBP).'); window.history.back();</script>";
                exit;
            }

            $convertida = false;
            if (function_exists('imagecreatefromjpeg')) {
                $convertida = fotoAnimalParaBase64($tmp_name, $info_img['mime']);
            }
            if (!$convertida) {
                $binario    = file_get_contents($tmp_name);
                $convertida = 'data:' . $info_img['mime'] . ';base64,' . base64_encode($binario);
            }

            $fotos_salvas[] = $convertida;
        }
    }
}

if (empty($fotos_salvas)) {
    echo "<script>alert('Por favor, envie pelo menos uma foto do animal.'); window.history.back();</script>";
    exit;
}

$foto_url = implode('|', array_slice($fotos_salvas, 0, 5));

try {
    $sql = "INSERT INTO animais (
                nome, especie, raca, sexo, porte, idade_aproximada, cor,
                castrado, vacinado, desvermifugado, necessidades_especiais, detalhe_especial,
                descricao, foto_url, status, cadastrado_por
            ) VALUES (
                :nome, :especie, :raca, :sexo, :porte, :idade_aproximada, :cor,
                :castrado, :vacinado, :desvermifugado, :necessidades_especiais, :detalhe_especial,
                :descricao, :foto_url, 'disponivel', :cadastrado_por
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'                   => $nome,
        ':especie'                => $especie,
        ':raca'                   => $raca,
        ':sexo'                   => $sexo,
        ':porte'                  => $porte,
        ':idade_aproximada'       => $idade_aproximada,
        ':cor'                    => $cor,
        ':castrado'               => $castrado,
        ':vacinado'               => $vacinado,
        ':desvermifugado'         => $desvermifugado,
        ':necessidades_especiais' => $necessidades_especiais,
        ':detalhe_especial'       => $detalhe_especial,
        ':descricao'              => $descricao,
        ':foto_url'               => $foto_url,
        ':cadastrado_por'         => $usuario_id
    ]);

    echo "<script>alert('Animal cadastrado com sucesso!'); window.location.href = 'index.php';</script>";
    exit;

} catch (PDOException $e) {
    echo "<script>alert('Erro ao salvar animal: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
    exit;
}