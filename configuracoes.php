<?php
session_start();
require_once 'banco/conexao.php';

if (empty($_SESSION['usuario_id'])) {
    header('Location: index.php');
    exit;
}

$usuario_id = (int)$_SESSION['usuario_id'];

function redimensionarAvatarBase64($tmp_name, $mime) {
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

// Processa atualização do formulário
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome          = trim($_POST['nome'] ?? '');
    $telefone      = !empty(trim($_POST['telefone'] ?? '')) ? trim($_POST['telefone']) : null;
    $nova_senha    = $_POST['nova_senha'] ?? '';

    $cnpj          = !empty(trim($_POST['cnpj'] ?? '')) ? trim($_POST['cnpj']) : null;
    $chave_pix     = !empty(trim($_POST['chave_pix'] ?? '')) ? trim($_POST['chave_pix']) : null;
    $redes_sociais = !empty(trim($_POST['redes_sociais'] ?? '')) ? trim($_POST['redes_sociais']) : null;

    $pref_especie  = !empty($_POST['pref_especie']) ? $_POST['pref_especie'] : null;
    $pref_porte    = !empty($_POST['pref_porte']) ? $_POST['pref_porte'] : null;
    $pref_raca     = !empty(trim($_POST['pref_raca'] ?? '')) ? trim($_POST['pref_raca']) : null;
    $pref_cor      = !empty(trim($_POST['pref_cor'] ?? '')) ? trim($_POST['pref_cor']) : null;

    if ($nome === '') {
        echo "<script>alert('O nome não pode ficar em branco.'); window.history.back();</script>";
        exit;
    }

    $stmtAtual = $pdo->prepare("SELECT foto_url, tipo FROM usuarios WHERE id = :id LIMIT 1");
    $stmtAtual->execute([':id' => $usuario_id]);
    $dadosAtuais = $stmtAtual->fetch();

    $foto_url = $dadosAtuais['foto_url'] ?? null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['foto']['tmp_name'];
        $info_img = @getimagesize($tmp_name);

        if ($info_img !== false) {
            $nova_foto = false;
            if (function_exists('imagecreatefromjpeg')) {
                $nova_foto = redimensionarAvatarBase64($tmp_name, $info_img['mime']);
            }
            if (!$nova_foto) {
                $binario   = file_get_contents($tmp_name);
                $nova_foto = 'data:' . $info_img['mime'] . ';base64,' . base64_encode($binario);
            }
            $foto_url = $nova_foto;
        } else {
            echo "<script>alert('Formato de imagem inválido. Envie JPG, PNG ou WEBP.'); window.history.back();</script>";
            exit;
        }
    }

    try {
        if (!empty($nova_senha)) {
            $senha_hash = password_hash($nova_senha, PASSWORD_DEFAULT);
            $sql = "UPDATE usuarios SET
                        nome = :nome, telefone = :telefone, senha = :senha,
                        cnpj = :cnpj, chave_pix = :chave_pix, redes_sociais = :redes_sociais,
                        foto_url = :foto_url, pref_especie = :pref_especie, pref_porte = :pref_porte,
                        pref_raca = :pref_raca, pref_cor = :pref_cor
                    WHERE id = :id";
            $params = [
                ':nome' => $nome, ':telefone' => $telefone, ':senha' => $senha_hash,
                ':cnpj' => $cnpj, ':chave_pix' => $chave_pix, ':redes_sociais' => $redes_sociais,
                ':foto_url' => $foto_url, ':pref_especie' => $pref_especie, ':pref_porte' => $pref_porte,
                ':pref_raca' => $pref_raca, ':pref_cor' => $pref_cor, ':id' => $usuario_id
            ];
        } else {
            $sql = "UPDATE usuarios SET
                        nome = :nome, telefone = :telefone,
                        cnpj = :cnpj, chave_pix = :chave_pix, redes_sociais = :redes_sociais,
                        foto_url = :foto_url, pref_especie = :pref_especie, pref_porte = :pref_porte,
                        pref_raca = :pref_raca, pref_cor = :pref_cor
                    WHERE id = :id";
            $params = [
                ':nome' => $nome, ':telefone' => $telefone,
                ':cnpj' => $cnpj, ':chave_pix' => $chave_pix, ':redes_sociais' => $redes_sociais,
                ':foto_url' => $foto_url, ':pref_especie' => $pref_especie, ':pref_porte' => $pref_porte,
                ':pref_raca' => $pref_raca, ':pref_cor' => $pref_cor, ':id' => $usuario_id
            ];
        }

        $stmtUpd = $pdo->prepare($sql);
        $stmtUpd->execute($params);

        $_SESSION['usuario_nome'] = $nome;
        $_SESSION['usuario_foto'] = $foto_url;

        echo "<script>alert('Configurações atualizadas com sucesso!'); window.location.href = 'configuracoes.php';</script>";
        exit;

    } catch (PDOException $e) {
        echo "<script>alert('Erro ao atualizar dados: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit;
    }
}

$stmtUser = $pdo->prepare("SELECT * FROM usuarios WHERE id = :id LIMIT 1");
$stmtUser->execute([':id' => $usuario_id]);
$user = $stmtUser->fetch();

$eh_ong = (($user['tipo'] ?? '') === 'ong');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patas Conectadas</title>
    <link rel="icon" type="image/png" href="fotos/logoSite.png">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .settings-container {
            max-width: 700px;
            width: 92%;
            margin: 36px auto;
            padding: 32px;
            background-color: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .avatar-preview-box {
            display: flex;
            align-items: center;
            gap: 20px;
            background-color: var(--bg-body);
            padding: 16px;
            border-radius: 14px;
            border: 1px solid var(--border-color);
            margin-bottom: 24px;
        }

        .avatar-preview-circle {
            width: 82px;
            height: 82px;
            border-radius: 50%;
            border: 3px solid var(--primary);
            overflow: hidden;
            background-color: #E8F5E9;
            color: var(--primary);
            font-size: 30px;
            font-weight: 800;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .avatar-preview-circle img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            margin: 22px 0 14px 0;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 6px;
        }

        .field-row {
            display: flex;
            gap: 15px;
        }

        @media (max-width: 600px) {
            .field-row { flex-direction: column; gap: 0; }
            .avatar-preview-box { flex-direction: column; text-align: center; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="index.php" class="btn btn-outline">← Voltar ao Início</a>
            <?php include 'includes/header_usuario.php'; ?>
        </div>
    </header>

    <div class="settings-container">
        <h2 style="font-size: 26px; font-weight: 800; color: var(--primary); margin-bottom: 4px;">Configurações da Conta</h2>
        <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 22px;">Atualize sua foto, dados de contato e informações complementares.</p>

        <form action="configuracoes.php" method="POST" enctype="multipart/form-data">

            <div class="avatar-preview-box">
                <div class="avatar-preview-circle" id="preview-wrapper">
                    <?php if (!empty($user['foto_url'])): ?>
                        <img id="preview-avatar" src="<?= htmlspecialchars($user['foto_url']) ?>" alt="Foto atual">
                    <?php else: ?>
                        <!-- Ícone padrão de perfil sem foto -->
                        <svg viewBox="0 0 24 24" width="46" height="46" fill="currentColor" aria-hidden="true">
                            <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
                        </svg>
                    <?php endif; ?>
                </div>
                <div style="flex: 1;">
                    <label for="foto" style="font-weight: 700; font-size: 14px; display: block; margin-bottom: 6px;">Alterar Foto de Perfil / Logo</label>
                    <input type="file" id="foto" name="foto" accept="image/png, image/jpeg, image/webp" onchange="atualizarPreviewFoto(this)">
                    <span style="font-size: 12px; color: var(--text-muted); display: block; margin-top: 4px;">Formatos aceitos: JPG, PNG ou WEBP.</span>
                </div>
            </div>

            <div class="section-title">Dados Principais</div>

            <div class="form-group">
                <label for="nome"><?= $eh_ong ? 'Nome da ONG / Instituição *' : 'Nome Completo *' ?></label>
                <input type="text" id="nome" name="nome" required value="<?= htmlspecialchars($user['nome']) ?>">
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="email">E-mail (não alterável)</label>
                    <input type="email" id="email" value="<?= htmlspecialchars($user['email']) ?>" disabled style="background-color: #f1f3f5; cursor: not-allowed;">
                </div>
                <div class="form-group" style="flex: 1;">
                    <label for="telefone">Telefone / WhatsApp</label>
                    <input type="tel" id="telefone" name="telefone" value="<?= htmlspecialchars($user['telefone'] ?? '') ?>" placeholder="(00) 00000-0000">
                </div>
            </div>

            <div class="form-group">
                <label for="nova_senha">Nova Senha (deixe em branco para manter a atual)</label>
                <input type="password" id="nova_senha" name="nova_senha" placeholder="Digite apenas se quiser trocar de senha">
            </div>

            <?php if ($eh_ong): ?>
                <div class="section-title">Informações da ONG & Doações</div>

                <div class="field-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="cnpj">CNPJ</label>
                        <input type="text" id="cnpj" name="cnpj" value="<?= htmlspecialchars($user['cnpj'] ?? '') ?>" placeholder="00.000.000/0000-00">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="chave_pix">Chave PIX para Doações</label>
                        <input type="text" id="chave_pix" name="chave_pix" value="<?= htmlspecialchars($user['chave_pix'] ?? '') ?>" placeholder="E-mail, CPF/CNPJ, Telefone ou Aleatória">
                    </div>
                </div>

                <div class="form-group">
                    <label for="redes_sociais">Link das Redes Sociais (Instagram / Site)</label>
                    <input type="text" id="redes_sociais" name="redes_sociais" value="<?= htmlspecialchars($user['redes_sociais'] ?? '') ?>" placeholder="https://instagram.com/suaong">
                </div>
            <?php else: ?>
                <div class="section-title">Preferências para Adoção (Opcional)</div>

                <div class="field-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_especie">Espécie de Interesse</label>
                        <select id="pref_especie" name="pref_especie">
                            <option value="">Sem preferência</option>
                            <option value="cachorro" <?= ($user['pref_especie'] ?? '') === 'cachorro' ? 'selected' : '' ?>>Cachorro</option>
                            <option value="gato" <?= ($user['pref_especie'] ?? '') === 'gato' ? 'selected' : '' ?>>Gato</option>
                            <option value="outro" <?= ($user['pref_especie'] ?? '') === 'outro' ? 'selected' : '' ?>>Outro</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_porte">Porte Preferido</label>
                        <select id="pref_porte" name="pref_porte">
                            <option value="">Sem preferência</option>
                            <option value="pequeno" <?= ($user['pref_porte'] ?? '') === 'pequeno' ? 'selected' : '' ?>>Pequeno</option>
                            <option value="medio" <?= ($user['pref_porte'] ?? '') === 'medio' ? 'selected' : '' ?>>Médio</option>
                            <option value="grande" <?= ($user['pref_porte'] ?? '') === 'grande' ? 'selected' : '' ?>>Grande</option>
                        </select>
                    </div>
                </div>

                <div class="field-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_raca">Raça Preferida</label>
                        <input type="text" id="pref_raca" name="pref_raca" value="<?= htmlspecialchars($user['pref_raca'] ?? '') ?>" placeholder="Ex: SRD, Poodle, Siamês">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_cor">Cor Preferida</label>
                        <input type="text" id="pref_cor" name="pref_cor" value="<?= htmlspecialchars($user['pref_cor'] ?? '') ?>" placeholder="Ex: Caramelo, Preto">
                    </div>
                </div>
            <?php endif; ?>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 16px; padding: 13px; font-size: 16px;">
                Salvar Alterações
            </button>
        </form>
    </div>

    <footer>
        <p><strong>🐾 Patas Conectadas</strong> — Plataforma de Adoção Responsável e Apoio às ONGs</p>
    </footer>

    <script>
        function atualizarPreviewFoto(input) {
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.getElementById('preview-wrapper');
                    wrapper.innerHTML = `<img src="${e.target.result}" alt="Nova foto">`;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>
</html>