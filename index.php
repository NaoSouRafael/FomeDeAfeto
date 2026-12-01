<?php
session_start();
require_once 'banco/conexao.php';

$busca = trim($_GET['busca'] ?? '');
$animais = [];

try {
    if ($busca !== '') {
        $sql = "SELECT a.*, u.nome AS nome_responsavel, u.telefone AS telefone_responsavel, u.email AS email_responsavel
                FROM animais a
                LEFT JOIN usuarios u ON a.cadastrado_por = u.id
                WHERE a.status = 'disponivel'
                  AND (a.nome LIKE :busca OR a.especie LIKE :busca OR a.raca LIKE :busca OR a.porte LIKE :busca OR a.cor LIKE :busca)
                ORDER BY a.criado_em DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([':busca' => "%$busca%"]);
    } else {
        $sql = "SELECT a.*, u.nome AS nome_responsavel, u.telefone AS telefone_responsavel, u.email AS email_responsavel
                FROM animais a
                LEFT JOIN usuarios u ON a.cadastrado_por = u.id
                WHERE a.status = 'disponivel'
                ORDER BY a.criado_em DESC";
        $stmt = $pdo->query($sql);
    }
    $animais = $stmt->fetchAll();
} catch (PDOException $e) {
    $erro_banco = "Erro ao carregar animais: " . $e->getMessage();
}

$usuario_logado = $_SESSION['usuario_nome'] ?? null;
$tipo_usuario   = $_SESSION['usuario_tipo'] ?? null;
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fome de Afeto</title>
    <link rel="stylesheet" href="css/global.css">

    <style>
        .search-box { display: flex; flex: 1; max-width: 420px; margin: 0 15px; }
        .search-box input { border-radius: var(--radius) 0 0 var(--radius); }
        .search-box button { border-radius: 0 var(--radius) var(--radius) 0; }

        .auth-buttons { display: flex; gap: 10px; align-items: center; }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .hero-title { text-align: center; margin-bottom: 30px; font-size: 28px; color: var(--text-main); }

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
        .tag {
            font-size: 12px; background-color: #e8f5e9; color: var(--secondary);
            font-weight: 600; padding: 4px 10px; border-radius: 20px;
            text-transform: capitalize;
        }

        .animal-desc { font-size: 14px; color: var(--text-muted); margin-bottom: 18px; flex: 1; }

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

        <form class="search-box" action="index.php" method="GET">
            <input type="text" name="busca" value="<?= htmlspecialchars($busca) ?>" placeholder="Buscar por nome, raça, porte, cor...">
            <button type="submit" class="btn btn-primary">🔎</button>
        </form>

        <div class="auth-buttons">
            <a href="ongs.php" class="btn btn-primary">🏠 ONGs</a>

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
        <h1 class="hero-title">Encontre seu novo CÃOpanheiro</h1>

        <?php if ($busca !== ''): ?>
            <p style="margin-bottom: 20px; color: var(--text-muted);">
                Resultados para: <strong>"<?= htmlspecialchars($busca) ?>"</strong> 
                (<a href="index.php" style="color: var(--primary);">Limpar filtro</a>)
            </p>
        <?php endif; ?>

        <div class="animals-grid">
            <?php if (!empty($animais)): ?>
                <?php foreach ($animais as $pet): ?>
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
                            <h2 class="animal-title"><?= htmlspecialchars($pet['nome']) ?></h2>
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
                                    '<?= htmlspecialchars(addslashes($pet['nome_responsavel'] ?? 'Abrigo / Protetor Parceiro')) ?>',
                                    '<?= htmlspecialchars(addslashes($pet['telefone_responsavel'] ?? 'Não informado')) ?>',
                                    '<?= htmlspecialchars(addslashes($pet['email_responsavel'] ?? 'Não informado')) ?>'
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
                <div style="grid-column: 1 / -1; text-align: center; padding: 40px; background: var(--bg-card); border-radius: var(--radius);">
                    <p style="font-size: 16px; color: var(--text-muted); margin-bottom: 15px;">
                        Nenhum animal disponível encontrado no momento.
                    </p>
                    <a href="cadastroAnimais.html" class="btn btn-primary">Cadastrar o primeiro pet</a>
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

    <!-- Modal Contato / Adoção -->
    <div id="modalAdocao" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharAdocao()">&times;</span>
            <h3 style="margin-bottom: 12px; color: var(--primary);">Adotar <span id="adocao-pet-nome"></span> 🐾</h3>
            <p style="font-size: 14px; color: var(--text-muted); margin-bottom: 15px;">
                Entre em contato com o responsável pelo pet para agendar uma visita ou entrevista de adoção:
            </p>
            <div style="background: #f8f9fa; padding: 15px; border-radius: 8px; font-size: 14px; line-height: 1.8;">
                <p><strong>Responsável / ONG:</strong> <span id="adocao-responsavel"></span></p>
                <p><strong>Telefone / WhatsApp:</strong> <span id="adocao-telefone"></span></p>
                <p><strong>E-mail:</strong> <span id="adocao-email"></span></p>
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

        function abrirAdocao(nomePet, responsavel, telefone, email) {
            document.getElementById('adocao-pet-nome').textContent = nomePet;
            document.getElementById('adocao-responsavel').textContent = responsavel;
            document.getElementById('adocao-telefone').textContent = telefone;
            document.getElementById('adocao-email').textContent = email;
            document.getElementById('modalAdocao').style.display = 'flex';
        }
        function fecharAdocao() { document.getElementById('modalAdocao').style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target === document.getElementById('modalLogin')) fecharLogin();
            if (event.target === document.getElementById('modalAdocao')) fecharAdocao();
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