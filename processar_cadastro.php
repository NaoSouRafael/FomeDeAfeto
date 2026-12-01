<?php
require_once 'banco/conexao.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // 1. Recebimento e higienização dos campos
    $tipo_raw      = $_POST['tipo_usuario'] ?? 'comum';
    $tipo          = in_array($tipo_raw, ['comum', 'ong', 'adm']) ? $tipo_raw : 'comum';

    $email         = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha_pura    = $_POST['senha'] ?? '';
    $nome          = trim($_POST['nome'] ?? '');

    $telefone      = !empty(trim($_POST['telefone'] ?? '')) ? trim($_POST['telefone']) : null;
    $cnpj          = !empty(trim($_POST['cnpj'] ?? '')) ? trim($_POST['cnpj']) : null;
    $chave_pix     = !empty(trim($_POST['chave_pix'] ?? '')) ? trim($_POST['chave_pix']) : null;
    $redes_sociais = !empty(trim($_POST['redes_sociais'] ?? '')) ? trim($_POST['redes_sociais']) : null;

    // Preferências
    $pref_especie  = !empty($_POST['pref_especie']) ? $_POST['pref_especie'] : null;
    $pref_porte    = !empty($_POST['pref_porte']) ? $_POST['pref_porte'] : null;
    $pref_raca     = !empty(trim($_POST['pref_raca'] ?? '')) ? trim($_POST['pref_raca']) : null;
    $pref_cor      = !empty(trim($_POST['pref_cor'] ?? '')) ? trim($_POST['pref_cor']) : null;

    // Validações básicas de preenchimento
    if (!$email || empty($senha_pura) || empty($nome)) {
        echo "<script>alert('Por favor, preencha todos os campos obrigatórios com um e-mail válido.'); window.history.back();</script>";
        exit;
    }

    // 2. Hash seguro da senha
    $senha_hash = password_hash($senha_pura, PASSWORD_DEFAULT);

    // 3. Upload seguro da imagem/logo
    $foto_url = null;
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $diretorio_uploads = 'uploads/perfis/';
        if (!is_dir($diretorio_uploads)) {
            mkdir($diretorio_uploads, 0755, true);
        }

        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $extensoes_permitidas = ['jpg', 'jpeg', 'png', 'webp'];

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime_real = finfo_file($finfo, $_FILES['foto']['tmp_name']);
        finfo_close($finfo);
        $mimes_permitidos = ['image/jpeg', 'image/png', 'image/webp'];

        if (in_array($extensao, $extensoes_permitidas) && in_array($mime_real, $mimes_permitidos)) {
            $nome_arquivo = uniqid('perfil_', true) . '.' . $extensao;
            $destino = $diretorio_uploads . $nome_arquivo;

            if (move_uploaded_file($_FILES['foto']['tmp_name'], $destino)) {
                $foto_url = $destino;
            }
        } else {
            echo "<script>alert('Formato de imagem inválido. Envie JPG, PNG ou WEBP.'); window.history.back();</script>";
            exit;
        }
    }

    // 4. Inserção no banco de dados via PDO Prepared Statements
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

        echo "<script>
                alert('Cadastro efetuado com sucesso!');
                window.location.href = 'index.html';
              </script>";
        exit;

    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            echo "<script>alert('Este e-mail já está cadastrado no sistema.'); window.history.back();</script>";
        } else {
            echo "Erro ao gravar no banco: " . $e->getMessage();
        }
    }
} else {
    header('Location: cadastroPessoas.html');
    exit;
}