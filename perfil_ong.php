<?php
session_start();
require_once 'banco/conexao.php';

$ong_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($ong_id <= 0) {
    header('Location: ongs.php');
    exit;
}

// 1. Busca os dados da ONG específica
$stmtOng = $pdo->prepare("SELECT id, nome, email, telefone, cnpj, chave_pix, redes_sociais, foto_url FROM usuarios WHERE id = :id AND tipo = 'ong' LIMIT 1");
$stmtOng->execute([':id' => $ong_id]);
$ong = $stmtOng->fetch();

if (!$ong) {
    echo "<script>alert('ONG não encontrada.'); window.location.href = 'ongs.php';</script>";
    exit;
}

// 2. Busca apenas os animais disponíveis cadastrados por esta ONG
$stmtPets = $pdo->prepare("SELECT * FROM animais WHERE cadastrado_por = :id AND status = 'disponivel' ORDER BY criado_em DESC");
$stmtPets->execute([':id' => $ong_id]);
$animais_ong = $stmtPets->fetchAll();

$usuario_logado = $_SESSION['usuario_nome'] ?? null;
$tipo_usuario   = $_SESSION['usuario_tipo'] ?? null;
$logo_ong       = !empty($ong['foto_url']) ? $ong['foto_url'] : 'fotos/PatasResgatadas.png';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ong['nome']) ?> - Fome de Afeto</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .container { max-width: 1100px; margin: 35px auto; padding: 0 20px; }

        /* Banner do Perfil da ONG */
        .ong-profile-header {
            background-color: var(--bg-card, #fff);
            border: 1px solid var(--border-color, #e0e0e0);
            border-radius: var(--radius, 12px);
            box-shadow: var(--shadow);
            padding: 28px;
            display: flex;
            gap: 28px;
            align-items: center;
            margin-bottom: 35px;
        }

        .ong-profile-logo {
            width: 160px;
            height: 160px;
            border-radius: 12px;
            object-fit: cover;
            border: 2px solid var(--border-color, #e0e0e0);
            background: #f5f5f5;
            flex-shrink: 0;
        }

        .ong-profile-info { flex: 1; }
        .ong-profile-info h1 { font-size: 28px; margin-bottom: 8px; color: var(--text-main); }

        .ong-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .tag {
            font-size: 12px; background-color: #e8f5e9; color: var(--secondary, #2e7d32);
            font-weight: 600; padding: 4px 12px; border-radius: 20px;
        }

        .ong-contact-box {
            background: #f8f9fa;
            padding: 14px 18px;
            border-radius: 8px;
            border: 1px solid #e9ecef;
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 10px;
            font-size: 14px;
        }

        .section-heading {
            font-size: 22px;
            margin-bottom: 20px;
            color: var(--text-main);
            border-bottom: 2px solid var(--border-color, #e0e0e0);
            padding-bottom: 8px;
        }

        /* Grid de Animais da ONG */
        .animals-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 25px;
        }

        .animal-card {
            background-color: var(--bg-card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            transition: transform 0.2s;
        }

        .animal-card:hover { transform: translateY(-3px); }
        .animal-img { width: 100%; height: 210px; object-fit: cover; background-color: #eee; }
        .animal-body { padding: 18px; display: flex; flex-direction: column; flex: 1; }
        .animal-title { font-size: 20px; margin-bottom: 8px; }
        .animal-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; }
        .animal-desc { font-size: 14px; color: var(--text-muted); margin-bottom: 18px; flex: 1; }

        /* Modal */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); justify-content: center; align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background-color: var(--bg-card); padding: 30px; border-radius: var(--radius);
            width: 90%; max-width: 420px; position: relative; box-shadow: var(--shadow);
        }
        .close-btn { position: absolute; top: 15px; right: 20px; cursor: pointer; font-size: 22px; color: var(--text-muted); }

        @media (max-width: 680px) {
            .ong-profile-header { flex-direction: column; text-align: center; }
            .ong-badges { justify-content: center; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Fome de Afeto</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="ongs.php" class="btn btn-outline">← Todas as ONGs</a>
            <a href="index.php" class="btn btn-primary">🐾 Início</a>
        </div>
    </header>

    <div class="container">

        <!-- Cabeçalho da ONG -->
        <div class="ong-profile-header">
            <img src="<?= htmlspecialchars($logo_ong) ?>" alt="Logo de <?= htmlspecialchars($ong['nome']) ?>" class="ong-profile-logo">
            <div class="ong-profile-info">
                <h1><?= htmlspecialchars($ong['nome']) ?></h1>
                <div class="ong-badges">
                    <span class="tag">ONG Verificada</span>
                    <span class="tag"><?= count($animais_ong) ?> pet(s) para adoção</span>
                    <?php if (!empty($ong['cnpj'])): ?>
                        <span class="tag">CNPJ: <?= htmlspecialchars($ong['cnpj']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="ong-contact-box">
                    <div>
                        <strong>💚 Chave PIX para Doação:</strong><br>
                        <span style="color: #2e7d32; font-weight: 700;">
                            <?= !empty($ong['chave_pix']) ? htmlspecialchars($ong['chave_pix']) : 'Não informada' ?>
                        </span>
                    </div>
                    <div>
                        <strong>📞 Telefone / WhatsApp:</strong><br>
                        <span><?= !empty($ong['telefone']) ? htmlspecialchars($ong['telefone']) : 'Não informado' ?></span>
                    </div>
                    <div>
                        <strong>✉️ E-mail:</strong><br>
                        <span><?= htmlspecialchars($ong['email']) ?></span>
                    </div>
                    <?php if (!empty($ong['redes_sociais'])): ?>
                        <div>
                            <strong>🌐 Redes Sociais:</strong><br>
                            <a href="<?= htmlspecialchars($ong['redes_sociais']) ?>" target="_blank" style="color: var(--primary); text-decoration: underline;">Acessar página</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Vitrine exclusiva dos animais desta ONG -->
        <h2 class="section-heading">Animais sob cuidado de <?= htmlspecialchars($ong['nome']) ?></h2>

        <div class="animals-grid">
            <?php if (!empty($animais_ong)): ?>
                <?php foreach ($animais_ong as $pet): ?>
                    <?php
                        $raw_foto = $pet['foto_url'] ?? '';
                        if (strpos($raw_foto, 'data:image') === 0) {
                            $foto_principal = $raw_foto;
                        } else {
                            $fotos = explode(',', $raw_foto);
                            $foto_principal = !empty($fotos[0]) ? $fotos[0] : 'fotos/bolt.jpg';
                        }
                    ?>
                    <div class="animal-card">
                        <img src="<?= htmlspecialchars($foto_principal) ?>" alt="Foto de <?= htmlspecialchars($pet['nome']) ?>" class="animal-img">
                        <div class="animal-body">
                            <h3 class="animal-title"><?= htmlspecialchars($pet['nome']) ?></h3>
                            <div class="animal-tags">
                                <span class="tag"><?= htmlspecialchars($pet['especie']) ?></span>
                                <span class="tag"><?= htmlspecialchars($pet['porte']) ?></span>
                                <?php if (!empty($pet['cor'])): ?>
                                    <span class="tag"><?= htmlspecialchars($pet['cor']) ?></span>
                                <?php endif; ?>
                                <?php if (!empty($pet['raca'])): ?>
                                    <span class="tag"><?= htmlspecialchars($pet['raca']) ?></span>
                                <?php endif; ?>
                            </div>
                            <p class="animal-desc"><?= nl2br(htmlspecialchars($pet['descricao'])) ?></p>
                            <button
                                type="button"
                                class="btn btn-primary"
                                style="width: 100%;"
                                onclick="abrirAdocao(
                                    '<?= htmlspecialchars(addslashes($pet['nome'])) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['nome'])) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['telefone'] ?? 'Não informado')) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['email'])) ?>'
                                )">
                                Quero Adotar / Contato
                            </button>

                            <?php if ($tipo_usuario === 'adm'): ?>
                                <form action="admin.php" method="POST" onsubmit="return confirm('Excluir este animal permanentemente?');" style="margin-top: 8px;">
                                    <input type="hidden" name="acao" value="excluir_animal">
                                    <input type="hidden" name="animal_id" value="<?= $pet['id'] ?>">
                                    <button type="submit" class="btn btn-outline" style="width: 100%; color: #d32f2f; border-color: #d32f2f; font-size: 13px;">
                                        🗑️ Remover Pet (ADM)
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 35px; background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border-color);">
                    <p style="color: var(--text-muted); font-size: 15px;">Esta ONG ainda não possui animais disponíveis cadastrados no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <!-- Modal Contato / Adoção -->
    <div id="modalAdocao" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharAdocao()">&times;</span>
            <h3 style="margin-bottom: 12px; color: var(--primary);">Adotar <span id="adocao-pet-nome"></span> 🐾</h3>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">
                Entre em contato com a ONG responsável pelo pet:
            </p>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-size: 14px; line-height: 1.8;">
                <p><strong>ONG Responsável:</strong> <span id="adocao-responsavel"></span></p>
                <p><strong>Telefone / WhatsApp:</strong> <span id="adocao-telefone"></span></p>
                <p><strong>E-mail:</strong> <span id="adocao-email"></span></p>
            </div>
        </div>
    </div>

    <script>
        function abrirAdocao(nomePet, responsavel, telefone, email) {
            document.getElementById('adocao-pet-nome').textContent = nomePet;
            document.getElementById('adocao-responsavel').textContent = responsavel;
            document.getElementById('adocao-telefone').textContent = telefone;
            document.getElementById('adocao-email').textContent = email;
            document.getElementById('modalAdocao').style.display = 'flex';
        }
        function fecharAdocao() { document.getElementById('modalAdocao').style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target === document.getElementById('modalAdocao')) fecharAdocao();
        };
    </script>
</body>
</html>