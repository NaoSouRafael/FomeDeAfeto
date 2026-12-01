<?php
session_start();
require_once 'banco/conexao.php';

$usuario_id   = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
$usuario_tipo = $_SESSION['usuario_tipo'] ?? '';
$animal_id    = isset($_REQUEST['id']) ? (int)$_REQUEST['id'] : 0;
$origem       = $_POST['origem'] ?? ($_GET['origem'] ?? 'index.php');

$paginas_permitidas = ['index.php', 'perfil_ong.php', 'admin.php'];
$pagina_base = strtok($origem, '?');
if (!in_array($pagina_base, $paginas_permitidas)) {
    $origem = 'index.php';
}

if ($usuario_id <= 0 || $animal_id <= 0) {
    header('Location: index.php');
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM animais WHERE id = :id LIMIT 1");
$stmt->execute([':id' => $animal_id]);
$pet = $stmt->fetch();

if (!$pet) {
    echo "<script>alert('Animal não encontrado.'); window.location.href = '$origem';</script>";
    exit;
}

if ($usuario_tipo !== 'adm' && (int)$pet['cadastrado_por'] !== $usuario_id) {
    echo "<script>alert('Você não tem permissão para editar este anúncio.'); window.location.href = '$origem';</script>";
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

$fotos_atuais = !empty($pet['foto_url']) ? array_values(array_filter(explode('|', $pet['foto_url']))) : [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome             = trim($_POST['nome_pet'] ?? '');
    $especie          = trim($_POST['especie'] ?? '');
    $raca             = !empty(trim($_POST['raca'] ?? '')) ? trim($_POST['raca']) : null;
    $sexo             = trim($_POST['sexo'] ?? '');
    $porte            = trim($_POST['porte'] ?? '');
    $idade_aproximada = trim($_POST['idade_aproximada'] ?? '');
    $cor              = trim($_POST['cor'] ?? '');
    $descricao        = trim($_POST['descricao'] ?? '');
    $status           = in_array($_POST['status'] ?? '', ['disponivel', 'em_processo', 'adotado']) ? $_POST['status'] : 'disponivel';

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

    $indices_manter = isset($_POST['manter_fotos']) && is_array($_POST['manter_fotos'])
                        ? array_map('intval', $_POST['manter_fotos'])
                        : [];
    $lista_final = [];
    foreach ($fotos_atuais as $idx => $url_existente) {
        if (in_array($idx, $indices_manter, true)) {
            $lista_final[] = $url_existente;
        }
    }

    if (isset($_FILES['fotos']) && is_array($_FILES['fotos']['tmp_name'])) {
        foreach ($_FILES['fotos']['tmp_name'] as $idx => $tmp_name) {
            if (count($lista_final) >= 5) {
                break;
            }
            if ($_FILES['fotos']['error'][$idx] === UPLOAD_ERR_OK && is_uploaded_file($tmp_name)) {
                $info_img = @getimagesize($tmp_name);
                if ($info_img === false) {
                    echo "<script>alert('Formato de imagem inválido. Use JPG, PNG ou WEBP.'); window.history.back();</script>";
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
                $lista_final[] = $convertida;
            }
        }
    }

    if (empty($lista_final)) {
        echo "<script>alert('O animal precisa ter pelo menos 1 foto.'); window.history.back();</script>";
        exit;
    }

    $foto_url = implode('|', array_slice($lista_final, 0, 5));

    try {
        $sql = "UPDATE animais SET
                    nome = :nome, especie = :especie, raca = :raca, sexo = :sexo,
                    porte = :porte, idade_aproximada = :idade_aproximada, cor = :cor,
                    castrado = :castrado, vacinado = :vacinado, desvermifugado = :desvermifugado,
                    necessidades_especiais = :necessidades_especiais, detalhe_especial = :detalhe_especial,
                    descricao = :descricao, foto_url = :foto_url, status = :status
                WHERE id = :id";

        $stmtUpd = $pdo->prepare($sql);
        $stmtUpd->execute([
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
            ':status'                 => $status,
            ':id'                     => $animal_id
        ]);

        echo "<script>alert('Informações do animal atualizadas com sucesso!'); window.location.href = '$origem';</script>";
        exit;

    } catch (PDOException $e) {
        echo "<script>alert('Erro ao atualizar animal: " . addslashes($e->getMessage()) . "'); window.history.back();</script>";
        exit;
    }
}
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
        .form-container {
            max-width: 720px;
            width: 92%;
            margin: 36px auto;
            padding: 32px;
            background-color: var(--bg-card);
            border-radius: 20px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary);
            margin: 20px 0 14px 0;
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 6px;
        }

        .field-row { display: flex; gap: 15px; }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin-top: 6px;
            background: var(--bg-body);
            padding: 14px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
        }

        .checkbox-item input[type="checkbox"] {
            width: 17px;
            height: 17px;
            cursor: pointer;
            accent-color: var(--primary);
        }

        .preview-container {
            display: flex;
            gap: 12px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .foto-box {
            position: relative;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
        }

        .preview-img {
            width: 90px;
            height: 90px;
            object-fit: cover;
            border-radius: 10px;
            border: 1.5px solid var(--border-color);
        }

        @media (max-width: 600px) {
            .field-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="<?= htmlspecialchars($origem) ?>" class="btn btn-outline">← Cancelar e Voltar</a>
            <?php include 'includes/header_usuario.php'; ?>
        </div>
    </header>

    <div class="form-container">
        <h2 style="margin-bottom: 6px; color: var(--primary); font-size: 26px; font-weight: 800;">
            Editar Anúncio: <?= htmlspecialchars($pet['nome']) ?>
        </h2>
        <p style="margin-bottom: 22px; color: var(--text-muted); font-size: 14px;">
            Atualize os dados, fotos (até 5) ou o status de adoção deste animal.
        </p>

        <form action="editar_animal.php" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= $pet['id'] ?>">
            <input type="hidden" name="origem" value="<?= htmlspecialchars($origem) ?>">

            <div class="section-title">Situação da Adoção</div>
            <div class="form-group">
                <label for="status">Status Atual *</label>
                <select id="status" name="status" required style="font-weight: 700;">
                    <option value="disponivel" <?= ($pet['status'] ?? '') === 'disponivel' ? 'selected' : '' ?>>🟢 Disponível para Adoção</option>
                    <option value="em_processo" <?= ($pet['status'] ?? '') === 'em_processo' ? 'selected' : '' ?>>🟡 Em Processo de Adoção</option>
                    <option value="adotado" <?= ($pet['status'] ?? '') === 'adotado' ? 'selected' : '' ?>>🎉 Já foi Adotado(a)!</option>
                </select>
            </div>

            <div class="section-title">Informações Principais</div>

            <div class="field-row">
                <div class="form-group" style="flex: 2;">
                    <label for="nome_pet">Nome do Animal *</label>
                    <input type="text" id="nome_pet" name="nome_pet" required value="<?= htmlspecialchars($pet['nome']) ?>">
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="especie">Espécie *</label>
                    <select id="especie" name="especie" required>
                        <option value="cachorro" <?= $pet['especie'] === 'cachorro' ? 'selected' : '' ?>>Cachorro</option>
                        <option value="gato" <?= $pet['especie'] === 'gato' ? 'selected' : '' ?>>Gato</option>
                        <option value="outro" <?= $pet['especie'] === 'outro' ? 'selected' : '' ?>>Outro</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="raca">Raça</label>
                    <input type="text" id="raca" name="raca" value="<?= htmlspecialchars($pet['raca'] ?? '') ?>" placeholder="Ex: Vira-lata (SRD), Poodle">
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="sexo">Sexo *</label>
                    <select id="sexo" name="sexo" required>
                        <option value="macho" <?= $pet['sexo'] === 'macho' ? 'selected' : '' ?>>Macho</option>
                        <option value="femea" <?= $pet['sexo'] === 'femea' ? 'selected' : '' ?>>Fêmea</option>
                    </select>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="porte">Porte *</label>
                    <select id="porte" name="porte" required>
                        <option value="pequeno" <?= $pet['porte'] === 'pequeno' ? 'selected' : '' ?>>Pequeno (Até 10kg)</option>
                        <option value="medio" <?= $pet['porte'] === 'medio' ? 'selected' : '' ?>>Médio (10kg a 25kg)</option>
                        <option value="grande" <?= $pet['porte'] === 'grande' ? 'selected' : '' ?>>Grande (Acima de 25kg)</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="idade_aproximada">Idade Aproximada *</label>
                    <select id="idade_aproximada" name="idade_aproximada" required>
                        <option value="filhote" <?= ($pet['idade_aproximada'] ?? '') === 'filhote' ? 'selected' : '' ?>>Filhote (Até 1 ano)</option>
                        <option value="adulto" <?= ($pet['idade_aproximada'] ?? '') === 'adulto' ? 'selected' : '' ?>>Adulto (1 a 7 anos)</option>
                        <option value="idoso" <?= ($pet['idade_aproximada'] ?? '') === 'idoso' ? 'selected' : '' ?>>Idoso (7+ anos)</option>
                    </select>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="cor">Cor Predominante *</label>
                    <input type="text" id="cor" name="cor" required value="<?= htmlspecialchars($pet['cor']) ?>">
                </div>
            </div>

            <div class="section-title">Condições de Saúde</div>

            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" name="castrado" value="1" <?= !empty($pet['castrado']) ? 'checked' : '' ?>> Castrado(a)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="vacinado" value="1" <?= !empty($pet['vacinado']) ? 'checked' : '' ?>> Vacinas em dia
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="desvermifugado" value="1" <?= !empty($pet['desvermifugado']) ? 'checked' : '' ?>> Desvermifugado(a)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="necessidades_especiais" value="1" <?= !empty($pet['necessidades_especiais']) ? 'checked' : '' ?> onchange="toggleNecessidadesEspeciais(this)"> Necessidades Especiais
                </label>
            </div>

            <div id="campo-detalhe-especial" class="form-group" style="display: <?= !empty($pet['necessidades_especiais']) ? 'block' : 'none' ?>; margin-top: 12px;">
                <label for="detalhe_especial">Descreva a condição de saúde ou necessidade especial:</label>
                <input type="text" id="detalhe_especial" name="detalhe_especial" value="<?= htmlspecialchars($pet['detalhe_especial'] ?? '') ?>">
            </div>

            <div class="section-title">Perfil & História</div>

            <div class="form-group">
                <label for="descricao">Sobre o Animal (História e Temperamento) *</label>
                <textarea id="descricao" name="descricao" rows="4" required><?= htmlspecialchars($pet['descricao']) ?></textarea>
            </div>

            <div class="section-title">Fotos do Pet (Máximo 5 no total)</div>

            <?php if (!empty($fotos_atuais)): ?>
                <div style="margin-bottom: 14px;">
                    <span style="font-size: 13px; font-weight: 700; color: var(--text-muted);">
                        Fotos atuais (desmarque a caixinha abaixo da foto se quiser removê-la):
                    </span>
                    <div class="preview-container">
                        <?php foreach ($fotos_atuais as $idx => $f): ?>
                            <label class="foto-box" style="cursor: pointer;">
                                <img src="<?= htmlspecialchars($f) ?>" class="preview-img" alt="Foto atual">
                                <span style="font-size: 12px; font-weight: 600;">
                                    <input type="checkbox" name="manter_fotos[]" value="<?= $idx ?>" checked onchange="atualizarContadorEdicao()"> Manter
                                </span>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endif; ?>

            <div class="form-group">
                <label for="fotos">Adicionar Novas Fotos (Você pode selecionar várias ou adicionar uma por vez):</label>
                <input type="file" id="fotos" name="fotos[]" accept="image/png, image/jpeg, image/webp" multiple onchange="gerenciarNovasFotos(this)">
                <div id="contador-fotos-edicao" style="font-size: 13px; font-weight: 700; color: var(--primary); margin-top: 6px;"></div>
                <div id="container-preview" class="preview-container"></div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 20px; padding: 14px; font-size: 16px;">
                Salvar Alterações
            </button>
        </form>
    </div>

    <footer>
        <p><strong>🐾 Patas Conectadas</strong> — Plataforma de Adoção Responsável e Apoio às ONGs</p>
    </footer>

    <script>
        const dtNovas = new DataTransfer();
        const MAX_TOTAL_FOTOS = 5;

        function contarFotosMantidas() {
            return document.querySelectorAll('input[name="manter_fotos[]"]:checked').length;
        }

        function atualizarContadorEdicao() {
            const total = contarFotosMantidas() + dtNovas.files.length;
            const el = document.getElementById('contador-fotos-edicao');
            el.textContent = `Total: ${total} de ${MAX_TOTAL_FOTOS} fotos`;
        }

        function gerenciarNovasFotos(input) {
            const arquivos = Array.from(input.files);
            for (const arq of arquivos) {
                if (!arq.type.match('image.*')) continue;
                if (contarFotosMantidas() + dtNovas.items.length >= MAX_TOTAL_FOTOS) {
                    alert('Limite máximo de 5 fotos atingido. Desmarque alguma foto atual se quiser trocar.');
                    break;
                }
                dtNovas.items.add(arq);
            }
            input.files = dtNovas.files;
            renderizarNovasPreviews();
        }

        function removerNovaFoto(index) {
            dtNovas.items.remove(index);
            document.getElementById('fotos').files = dtNovas.files;
            renderizarNovasPreviews();
        }

        function renderizarNovasPreviews() {
            const container = document.getElementById('container-preview');
            container.innerHTML = '';
            atualizarContadorEdicao();

            Array.from(dtNovas.files).forEach((file, idx) => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const wrapper = document.createElement('div');
                    wrapper.className = 'foto-box';

                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.className = 'preview-img';

                    const btnDel = document.createElement('button');
                    btnDel.type = 'button';
                    btnDel.textContent = '×';
                    btnDel.onclick = () => removerNovaFoto(idx);
                    btnDel.style.cssText = 'position:absolute; top:-6px; right:-6px; background:#d32f2f; color:#fff; border:none; border-radius:50%; width:22px; height:22px; font-weight:bold; cursor:pointer; line-height:20px;';

                    wrapper.appendChild(img);
                    wrapper.appendChild(btnDel);
                    container.appendChild(wrapper);
                };
                reader.readAsDataURL(file);
            });
        }

        atualizarContadorEdicao();

        function toggleNecessidadesEspeciais(checkbox) {
            const campoEspecial = document.getElementById('campo-detalhe-especial');
            const inputDetalhe = document.getElementById('detalhe_especial');
            if (checkbox.checked) {
                campoEspecial.style.display = 'block';
                inputDetalhe.setAttribute('required', 'required');
            } else {
                campoEspecial.style.display = 'none';
                inputDetalhe.removeAttribute('required');
                inputDetalhe.value = '';
            }
        }
    </script>
</body>
</html>