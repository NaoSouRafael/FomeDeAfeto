<?php
session_start();
header('Content-Type: application/json; charset=utf-8');
require_once 'banco/conexao.php';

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

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método de requisição inválido.']);
    exit;
}

$usuario_id = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
if ($usuario_id <= 0) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Você precisa estar logado para cadastrar um animal.']);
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
    echo json_encode(['sucesso' => false, 'mensagem' => 'Por favor, preencha todos os campos obrigatórios.']);
    exit;
}

// Processa as fotos enviadas e une com '|'
$fotos_base64 = [];
if (isset($_FILES['fotos']) && is_array($_FILES['fotos']['tmp_name'])) {
    foreach ($_FILES['fotos']['tmp_name'] as $idx => $tmp_name) {
        if ($_FILES['fotos']['error'][$idx] === UPLOAD_ERR_OK && is_uploaded_file($tmp_name)) {
            $info_img = @getimagesize($tmp_name);
            if ($info_img === false) {
                echo json_encode(['sucesso' => false, 'mensagem' => 'Uma das imagens enviadas tem formato inválido. Use JPG, PNG ou WEBP.']);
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
            $fotos_base64[] = $convertida;
        }
    }
}

if (empty($fotos_base64)) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Envie pelo menos uma foto válida do animal.']);
    exit;
}

$foto_url = implode('|', $fotos_base64);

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

    echo json_encode([
        'sucesso'  => true,
        'mensagem' => 'Animal cadastrado com sucesso!'
    ]);
    exit;

} catch (PDOException $e) {
    echo json_encode([
        'sucesso'  => false,
        'mensagem' => 'Erro ao salvar no banco de dados: ' . $e->getMessage()
    ]);
    exit;
}