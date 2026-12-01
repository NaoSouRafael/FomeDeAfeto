<?php
session_start();
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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

    $cadastrado_por = $_SESSION['usuario_id'] ?? null;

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
        echo "<script>alert('Por favor, preencha todos os campos obrigatórios corretamente.'); window.history.back();</script>";
        exit;
    }

    // 3. Upload seguro de múltiplas fotos
    $caminhos_salvos = [];
    if (isset($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
        $diretorio_uploads = 'uploads/animais/';
        if (!is_dir($diretorio_uploads)) {
            mkdir($diretorio_uploads, 0755, true);
        }

        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];
        $mimes_permitidos     = ['image/jpeg', 'image/png', 'image/webp'];
        $total_arquivos       = count($_FILES['fotos']['name']);

        for ($i = 0; $i < $total_arquivos; $i++) {
            if ($_FILES['fotos']['error'][$i] === UPLOAD_ERR_OK) {
                $tmp_name = $_FILES['fotos']['tmp_name'][$i];
                $extensao = strtolower(pathinfo($_FILES['fotos']['name'][$i], PATHINFO_EXTENSION));

                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime_real = finfo_file($finfo, $tmp_name);
                finfo_close($finfo);

                if (in_array($extensao, $extensoes_permitidas) && in_array($mime_real, $mimes_permitidos)) {
                    $nome_arquivo = uniqid('pet_', true) . '.' . $extensao;
                    $destino = $diretorio_uploads . $nome_arquivo;

                    if (move_uploaded_file($tmp_name, $destino)) {
                        $caminhos_salvos[] = $destino;
                    }
                }
            }
        }
    }

    if (empty($caminhos_salvos)) {
        echo "<script>alert('Envie pelo menos uma foto válida (.JPG, .PNG ou .WEBP).'); window.history.back();</script>";
        exit;
    }

    $foto_url = implode(',', $caminhos_salvos);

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
            ':foto_url'               => $foto_url,
            ':cadastrado_por'         => $cadastrado_por
        ]);

        echo "<script>
                alert('Animal cadastrado para adoção com sucesso!');
                window.location.href = 'index.html';
              </script>";
        exit;

    } catch (PDOException $e) {
        echo "Erro ao cadastrar animal: " . $e->getMessage();
    }
} else {
    header('Location: cadastroAnimais.html');
    exit;
}   