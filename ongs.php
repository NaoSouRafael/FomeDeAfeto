<?php
session_start();
require_once 'banco/conexao.php';

$busca = trim($_GET['busca'] ?? '');
$ongs_banco = [];

try {
    if ($busca !== '') {
        $sql = "SELECT id, nome, email, telefone, cnpj, chave_pix, redes_sociais, foto_url
                FROM usuarios
                WHERE tipo = 'ong' AND (nome LIKE :busca OR cnpj LIKE :busca)
                ORDER BY criado_em DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':busca' => "%$busca%"]);
    } else {
        $sql = "SELECT id, nome, email, telefone, cnpj, chave_pix, redes_sociais, foto_url
                FROM usuarios
                WHERE tipo = 'ong'
                ORDER BY criado_em DESC";
        $stmt = $pdo->query($sql);
    }
    $ongs_banco = $stmt->fetchAll();
} catch (PDOException $e) {
    $erro_banco = "Erro ao carregar ONGs: " . $e->getMessage();
}

$usuario_logado = $_SESSION['usuario_nome'] ?? null;
$tipo_usuario   = $_SESSION['usuario_tipo'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fome de Afeto - ONGs Parceiras</title>
    <link rel="stylesheet" href="css/global.css">

    <style>
        .search-box { display: flex; flex: 1; max-width: 420px; margin: 0 15px; }
        .search-box input { border-radius: var(--radius) 0 0 var(--radius); }
        .search-box button { border-radius: 0 var(--radius) var(--radius) 0; }

        .auth-buttons { display: flex; gap: 10px; align-items: center; }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .hero-title { text-align: center; margin-bottom: 30px; font-size: 28px; color: var(--text-main); }

        .ongs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(480px, 1fr));
            gap: 25px;
        }

        .ong-card {
            background-color: var(--bg-card);
            border-radius: var(--radius);
            overflow: hidden;
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
            display: flex;
            flex-direction: row;
            transition: transform 0.2s;
            min-height: 220px;
        }

        .ong-card:hover { transform: translateY(-3px); }

        .ong-img { 
            width: 180px; 
            min-width: 180px;
            height: 220px; 
            object-fit: cover; 
            background-color: #eee; 
        }

        .ong-body { 
            padding: 20px; 
            display: flex; 
            flex-direction: column; 
            flex: 1; 
            justify-content: space-between;
        }

        .ong-header {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .ong-title { 
            font-size: 22px; 
            font-weight: 700;
            color: var(--text-main);
            margin: 0;
            line-height: 1.2;
        }
        
        .ong-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-top: 6px; }
        .tag {
            font-size: 11px; 
            background-color: #e8f5e9; 
            color: var(--secondary);
            font-weight: 600; 
            padding: 4px 10px; 
            border-radius: 20px;
        }

        .ong-desc { 
            font-size: 14px; 
            color: var(--text-muted); 
            margin: 12px 0 16px 0; 
            line-height: 1.4;
            flex: 1;
        }

        .ong-actions {
            display: flex;
            gap: 10px;
        }

        @media (max-width: 580px) {
            .ongs-grid { grid-template-columns: 1fr; }
            .ong-card { flex-direction: column; }
            .ong-img { width: 100%; height: 180px; }
        }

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

        /* Botão Flutuante de Adicionar Animal */
        .fab-add-pet {
            position: fixed;
            bottom: 28px;
            right: 28px;
            background-color: var(--primary, #2e7d32);
            color: #ffffff;
            padding: 14px 22px;
            border-radius: 50px;
            text-decoration: none;
            font-weight: 700;
            font-size: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 6px 16px rgba(0, 0, 0, 0.22);
            z-index: 999;
            transition: transform 0.2s ease, background-color 0.2s ease, box-shadow 0.2s ease;
        }

        .fab-add-pet:hover {
            background-color: var(--secondary, #1b5e20);
            transform: translateY(-3px) scale(1.03);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.28);
        }

        .fab-add-pet .fab-icon {
            font-size: 20px;
            line-height: 1;
        }

        @media (max-width: 600px) {
            .fab-add-pet {
                bottom: 20px;
                right: 20px;
                padding: 12px 18px;
                font-size: 14px;
            }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Fome de Afeto</a>

        <form class="search-box" action="ongs.php" method="GET">
            <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar por nome ou CNPJ da ONG...">
            <button type="submit" class="btn btn-primary">🔎</button>
        </form>

        <div class="auth-buttons">
            <a href="index.php" class="btn btn-primary">🐾 Animais</a>
            
            <?php if ($usuario_logado): ?>
                <?php if ($tipo_usuario === 'adm'): ?>
                    <a href="admin.php" class="btn btn-primary" style="background-color: #c2185b; border-color: #c2185b;">⚙️ Painel ADM</a>
                <?php endif; ?>
                <span style="font-size: 14px; font-weight: 600;">Olá, <?= htmlspecialchars(explode(' ', $usuario_logado)[0]) ?></span>
                <a href="logout.php" class="btn btn-outline" style="color: #d32f2f; border-color: #d32f2f;">Sair</a>
            <?php else: ?>
                <button class="btn btn-outline" onclick="abrirLogin()">Login</button>
                <a href="cadastroPessoas.html" class="btn btn-primary">Cadastrar</a>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">
        <h1 class="hero-title">ONGs de Adoção e Proteção Animal</h1>

        <?php if ($busca !== ''): ?>
            <p style="margin-bottom: 20px; color: var(--text-muted);">
                Resultados para: <strong>"<?= htmlspecialchars($busca) ?>"</strong> 
                (<a href="ongs.php" style="color: var(--primary);">Limpar filtro</a>)
            </p>
        <?php endif; ?>

        <div class="ongs-grid">

            <!-- ONGs Cadastradas no Banco de Dados -->
            <?php foreach ($ongs_banco as $ong): ?>
                <?php $logo = !empty($ong['foto_url']) ? $ong['foto_url'] : 'fotos/PatasResgatadas.png'; ?>
                <div class="ong-card">
                    <img src="<?= htmlspecialchars($logo) ?>" alt="Logo de <?= htmlspecialchars($ong['nome']) ?>" class="ong-img">
                    <div class="ong-body">
                        <div class="ong-header">
                            <h2 class="ong-title"><?= htmlspecialchars($ong['nome']) ?></h2>
                            <div class="ong-tags">
                                <span class="tag">ONG Parceira</span>
                                <?php if (!empty($ong['cnpj'])): ?>
                                    <span class="tag">CNPJ: <?= htmlspecialchars($ong['cnpj']) ?></span>
                                <?php endif; ?>
                            </div>
                        </div>
                        <p class="ong-desc">
                            Instituição cadastrada na plataforma Fome de Afeto para resgate e adoção responsável.
                        </p>
                        <div class="ong-actions">
                            <button 
                                type="button" 
                                class="btn btn-primary" 
                                style="flex: 1; text-align: center;"
                                onclick="abrirDoacao(
                                    '<?= htmlspecialchars(addslashes($ong['nome'])) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['chave_pix'] ?? 'Não cadastrada')) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['telefone'] ?? 'Não informado')) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['email'] ?? 'Não informado')) ?>',
                                    '<?= htmlspecialchars(addslashes($ong['redes_sociais'] ?? '')) ?>'
                                )">
                                Ajudar / Doar
                            </button>
                            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>

            <!-- ONGs Fixas de Demonstração -->
            <?php if ($busca === ''): ?>
                <div class="ong-card">
                    <img src="fotos/PatasResgatadas.png" alt="Logo da Patas Resgatadas" class="ong-img">
                    <div class="ong-body">
                        <div class="ong-header">
                            <h2 class="ong-title">Patas Resgatadas</h2>
                            <div class="ong-tags">
                                <span class="tag">Adoção</span>
                                <span class="tag">Cães & Gatos</span>
                                <span class="tag">São Paulo / SP</span>
                            </div>
                        </div>
                        <p class="ong-desc">Atuamos no resgate, reabilitação e encaminhamento de animais abandonados para lares responsáveis há mais de 8 anos.</p>
                        <div class="ong-actions">
                            <button type="button" class="btn btn-primary" style="flex: 1;" onclick="abrirDoacao('Patas Resgatadas', 'contato@patasresgatadas.org.br', '(11) 99999-1111', 'contato@patasresgatadas.org.br', '')">Ajudar / Doar</button>
                            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                        </div>
                    </div>
                </div>

                <div class="ong-card">
                    <img src="fotos/AmigoFiel.png" alt="Logo do Instituto Amigo Fiel" class="ong-img">
                    <div class="ong-body">
                        <div class="ong-header">
                            <h2 class="ong-title">Instituto Amigo Fiel</h2>
                            <div class="ong-tags">
                                <span class="tag">Castração</span>
                                <span class="tag">Resgate</span>
                                <span class="tag">Campinas / SP</span>
                            </div>
                        </div>
                        <p class="ong-desc">Focados em feiras de adoção no interior paulista e projetos de castração comunitária para controle populacional.</p>
                        <div class="ong-actions">
                            <button type="button" class="btn btn-primary" style="flex: 1;" onclick="abrirDoacao('Instituto Amigo Fiel', '12.345.678/0001-99', '(19) 98888-2222', 'amigofiel@ong.org.br', '')">Ajudar / Doar</button>
                            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                        </div>
                    </div>
                </div>

                <div class="ong-card">
                    <img src="fotos/SOSBichosDeRua.png" alt="Logo do SOS Bichos de Rua" class="ong-img">
                    <div class="ong-body">
                        <div class="ong-header">
                            <h2 class="ong-title">SOS Bichos de Rua</h2>
                            <div class="ong-tags">
                                <span class="tag">Refúgio</span>
                                <span class="tag">Especial Gatos</span>
                                <span class="tag">Curitiba / PR</span>
                            </div>
                        </div>
                        <p class="ong-desc">Abrigo com estrutura própria para cuidados de felinos resgatados de situações de risco e maus-tratos.</p>
                        <div class="ong-actions">
                            <button type="button" class="btn btn-primary" style="flex: 1;" onclick="abrirDoacao('SOS Bichos de Rua', 'sosbichos@pix.org.br', '(41) 97777-3333', 'sosbichos@ong.org.br', '')">Ajudar / Doar</button>
                            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                        </div>
                    </div>
                </div>

                <div class="ong-card">
                    <img src="fotos/Anjos4Patas.png" alt="Logo da Anjos de 4 Patas" class="ong-img">
                    <div class="ong-body">
                        <div class="ong-header">
                            <h2 class="ong-title">Anjos de 4 Patas</h2>
                            <div class="ong-tags">
                                <span class="tag">Reabilitação</span>
                                <span class="tag">Cães Idosos</span>
                                <span class="tag">Belo Horizonte / MG</span>
                            </div>
                        </div>
                        <p class="ong-desc">Dedicação total ao cuidado de animais idosos e com deficiências físicas, garantindo qualidade de vida e adoção especial.</p>
                        <div class="ong-actions">
                            <button type="button" class="btn btn-primary" style="flex: 1;" onclick="abrirDoacao('Anjos de 4 Patas', 'anjos4patas@pix.org.br', '(31) 96666-4444', 'anjos4patas@ong.org.br', '')">Ajudar / Doar</button>
                            <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

        </div>
    </div>

    <!-- Modal Login -->
    <div id="modalLogin" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharLogin()">&times;</span>
            <h3 style="margin-bottom: 20px; text-align: center;">Entrar no Sistema</h3>

            <form action="login.php" method="POST">
                <div class="form-group">
                    <label for="login-email">E-mail:</label>
                    <input type="email" id="login-email" name="email" required placeholder="seuemail@exemplo.com">
                </div>
                <div class="form-group">
                    <label for="login-senha">Senha:</label>
                    <input type="password" id="login-senha" name="senha" required>
                </div>
                <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">Entrar</button>
            </form>

            <div style="text-align: center; margin-top: 15px;">
                <p style="font-size: 13px; color: var(--text-muted);">Ainda não tem conta? <a href="cadastroPessoas.html" style="color: var(--secondary); text-decoration: underline;">Cadastre-se aqui</a></p>
            </div>
        </div>
    </div>

    <!-- Modal Ajudar / Doar -->
    <div id="modalDoacao" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharDoacao()">&times;</span>
            <h3 style="margin-bottom: 12px; color: var(--primary);">Apoiar <span id="doacao-ong-nome"></span> 💚</h3>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">
                Sua contribuição ajuda na compra de ração, vacinas e tratamentos veterinários:
            </p>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-size: 14px; line-height: 1.8;">
                <p><strong>Chave PIX:</strong> <span id="doacao-pix" style="color: #2e7d32; font-weight: bold;"></span></p>
                <p><strong>Telefone / WhatsApp:</strong> <span id="doacao-telefone"></span></p>
                <p><strong>E-mail:</strong> <span id="doacao-email"></span></p>
                <p id="linha-redes" style="display: none;"><strong>Redes Sociais:</strong> <a id="doacao-redes" href="#" target="_blank" style="color: var(--primary);">Acessar perfil</a></p>
            </div>
        </div>
    </div>

    <!-- Botão Flutuante (Aparece apenas quando está logado) -->
    <?php if ($usuario_logado): ?>
        <a href="cadastroAnimais.html" class="fab-add-pet" title="Cadastrar novo animal para adoção">
            <span class="fab-icon">+</span>
            <span>Adicionar Pet</span>
        </a>
    <?php endif; ?>

    <script>
        function abrirLogin() { document.getElementById('modalLogin').style.display = 'flex'; }
        function fecharLogin() { document.getElementById('modalLogin').style.display = 'none'; }

        function abrirDoacao(nome, pix, telefone, email, redes) {
            document.getElementById('doacao-ong-nome').textContent = nome;
            document.getElementById('doacao-pix').textContent = pix;
            document.getElementById('doacao-telefone').textContent = telefone;
            document.getElementById('doacao-email').textContent = email;

            const linhaRedes = document.getElementById('linha-redes');
            const linkRedes = document.getElementById('doacao-redes');
            if (redes && redes.trim() !== '') {
                linkRedes.href = redes;
                linhaRedes.style.display = 'block';
            } else {
                linhaRedes.style.display = 'none';
            }

            document.getElementById('modalDoacao').style.display = 'flex';
        }
        function fecharDoacao() { document.getElementById('modalDoacao').style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target === document.getElementById('modalLogin')) fecharLogin();
            if (event.target === document.getElementById('modalDoacao')) fecharDoacao();
        };

        document.querySelectorAll('input').forEach(input => {
            input.addEventListener('invalid', function() {
                if (this.validity.valueMissing) this.setCustomValidity('Por favor, preencha este campo.');
                if (this.validity.typeMismatch && this.type === 'email') this.setCustomValidity('Por favor, informe um e-mail válido.');
            });
            input.addEventListener('input', function() { this.setCustomValidity(''); });
        });
    </script>
</body>
</html>