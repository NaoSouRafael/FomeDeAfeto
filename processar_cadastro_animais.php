<?php
header('Content-Type: application/json; charset=utf-8');
session_start();
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Método de envio inválido.']);
    exit;
}

// 1. Recebimento e higienização dos dados
$nome             = trim($_POST['nome_pet'] ?? '');
$especie          = $_POST['especie'] ?? '';
$raca             = !empty(trim($_POST['raca'] ?? '')) ? trim($_POST['raca']) : 'SRD (Sem Raça Definida)';
$sexo             = $_POST['sexo'] ?? '';
$porte            = $_POST['porte'] ?? '';
$idade_aproximada = $_POST['idade_aproximada'] ?? '';
$cor              = trim($_POST['cor'] ?? '');
$descricao        = trim($_POST['descricao'] ?? '');

// Checkboxes de saúde
$castrado               = isset($_POST['castrado']) ? 1 : 0;
$vacinado               = isset($_POST['vacinado']) ? 1 : 0;
$desvermifugado         = isset($_POST['desvermifugado']) ? 1 : 0;
$necessidades_especiais = isset($_POST['necessidades_especiais']) ? 1 : 0;
$detalhe_especial       = ($necessidades_especiais && !empty(trim($_POST['detalhe_especial'] ?? '')))
                          ? trim($_POST['detalhe_especial'])
                          : null;

// Verifica se o ID do usuário logado existe no banco
$cadastrado_por = null;
if (!empty($_SESSION['usuario_id'])) {
    $checkUser = $pdo->prepare("SELECT id FROM usuarios WHERE id = :id LIMIT 1");
    $checkUser->execute([':id' => $_SESSION['usuario_id']]);
    if ($checkUser->fetch()) {
        $cadastrado_por = $_SESSION['usuario_id'];
    }
}

// 2. Validações básicas e de ENUM
$especies_validas = ['cachorro', 'gato', 'outro'];
$sexos_validos    = ['macho', 'femea'];
$portes_validos   = ['pequeno', 'medio', 'grande'];

if (
    empty($nome) || empty($cor) || empty($descricao) ||
    !in_array($especie, $especies_validas) ||
    !in_array($sexo, $sexos_validos) ||
    !in_array($porte, $portes_validos)
) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Por favor, preencha todos os campos obrigatórios corretamente.']);
    exit;
}

// 3. Função para comprimir e converter imagem em Base64 (persistente no Render)
function imagemParaBase64($tmp_name, $mime) {
    switch ($mime) {
        case 'image/jpeg': $img = @imagecreatefromjpeg($tmp_name); break;
        case 'image/png':  $img = @imagecreatefrompng($tmp_name); break;
        case 'image/webp': $img = @imagecreatefromwebp($tmp_name); break;
        default: return false;
    }
    if (!$img) return false;

    $largura_orig = imagesx($img);
    $altura_orig  = imagesy($img);
    $largura_max  = 800;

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

$foto_base64 = null;
if (isset($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
    $erro_upload = $_FILES['fotos']['error'][0];

    if ($erro_upload === UPLOAD_ERR_INI_SIZE || $erro_upload === UPLOAD_ERR_FORM_SIZE) {
        echo json_encode(['sucesso' => false, 'mensagem' => 'A imagem é muito pesada (máximo 2MB).']);
        exit;
    }

    if ($erro_upload === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['fotos']['tmp_name'][0];
        $info_img = @getimagesize($tmp_name);

        if ($info_img !== false) {
            if (function_exists('imagecreatefromjpeg')) {
                $foto_base64 = imagemParaBase64($tmp_name, $info_img['mime']);
            }
            if (!$foto_base64) {
                $binario = file_get_contents($tmp_name);
                $foto_base64 = 'data:' . $info_img['mime'] . ';base64,' . base64_encode($binario);
            }
        }
    }
}

if (!$foto_base64) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Envie uma foto válida (.JPG, .PNG ou .WEBP).']);
    exit;
}

// 4. Inserção no banco de dados
try {
    $sql = "INSERT INTO animais (
                nome, especie, raca, porte, sexo, idade_aproximada, cor,
                castrado, vacinado, desvermifugado, necessidades_especiais,
                detalhe_especial, descricao, foto_url, cadastrado_por
            ) VALUES (
                :nome, :especie, :raca, :porte, :sexo, :idade_aproximada, :cor,
                :castrado, :vacinado, :desvermifugado, :necessidades_especiais,
                :detalhe_especial, :descricao, :foto_url, :cadastrado_por
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'                   => $nome,
        ':especie'                => $especie,
        ':raca'                   => $raca,
        ':porte'                  => $porte,
        ':sexo'                   => $sexo,
        ':idade_aproximada'       => $idade_aproximada,
        ':cor'                    => $cor,
        ':castrado'               => $castrado,
        ':vacinado'               => $vacinado,
        ':desvermifugado'         => $desvermifugado,
        ':necessidades_especiais' => $necessidades_especiais,
        ':detalhe_especial'       => $detalhe_especial,
        ':descricao'              => $descricao,
        ':foto_url'               => $foto_base64,
        ':cadastrado_por'         => $cadastrado_por
    ]);

    echo json_encode(['sucesso' => true, 'mensagem' => 'Animal cadastrado para adoção com sucesso!']);
    exit;

} catch (PDOException $e) {
    echo json_encode(['sucesso' => false, 'mensagem' => 'Erro no banco de dados: ' . $e->getMessage()]);
    exit;
}