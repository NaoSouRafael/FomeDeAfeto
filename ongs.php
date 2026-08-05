<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fome de Afeto - ONGs Parceiras</title>
    <link rel="stylesheet" href="css/global.css">
    
    <!-- SDK Oficial do Google Login -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <style>
        /* Estilos específicos da página de ONGs */
        .search-box { display: flex; flex: 1; max-width: 420px; margin: 0 15px; }
        .search-box input { border-radius: var(--radius) 0 0 var(--radius); }
        .search-box button { border-radius: 0 var(--radius) var(--radius) 0; }

        .auth-buttons { display: flex; gap: 10px; }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }
        .hero-title { text-align: center; margin-bottom: 30px; font-size: 28px; color: var(--text-main); }

        /* Grid adaptada para cards na horizontal */
        .ongs-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(480px, 1fr));
            gap: 25px;
        }

        /* Estrutura do Card Horizontal (Foto à esquerda) */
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

        /* Foto na Esquerda */
        .ong-img { 
            width: 180px; 
            min-width: 180px;
            height: 100%; 
            object-fit: cover; 
            background-color: #eee; 
        }

        /* Conteúdo na Direita */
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

        /* Nome em fonte grande na direita */
        .ong-title { 
            font-size: 24px; 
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

        /* Descrição embaixo */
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

        /* Responsividade para telas menores/celulares */
        @media (max-width: 580px) {
            .ongs-grid {
                grid-template-columns: 1fr;
            }
            .ong-card {
                flex-direction: column;
            }
            .ong-img {
                width: 100%;
                height: 180px;
            }
        }

        /* Modal e Divisor */
        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.5); justify-content: center; align-items: center;
            z-index: 1000;
        }
        .modal-content {
            background-color: var(--bg-card); padding: 30px; border-radius: var(--radius);
            width: 100%; max-width: 380px; position: relative; box-shadow: var(--shadow);
        }
        .close-btn { position: absolute; top: 15px; right: 20px; cursor: pointer; font-size: 20px; color: var(--text-muted); }

        .divisor-ou {
            display: flex; align-items: center; text-align: center; margin: 15px 0;
            color: var(--text-muted); font-size: 12px;
        }
        .divisor-ou::before, .divisor-ou::after {
            content: ''; flex: 1; border-bottom: 1px solid var(--border-color);
        }
        .divisor-ou span { padding: 0 10px; }
    </style>
</head>
<body>

    <header>
        <!-- Clique no logo volta para o index -->
        <a href="index.php" class="logo">🐾 Fome de Afeto</a>

        <form class="search-box" action="ongs.php" method="GET">
            <input type="text" name="busca" placeholder="Buscar por ONG, cidade ou projeto...">
            <button type="submit" class="btn btn-primary">🔎</button>
        </form>

        <div class="auth-buttons">
            <!-- BOTÃO CORRIGIDO: Redireciona de volta para a tela inicial de animais -->
            <a href="index.php" class="btn btn-primary">🐾 Animais</a>
            
            <button class="btn btn-outline" onclick="abrirLogin()">Login</button>
            <a href="cadastro.php" class="btn btn-primary">Cadastrar</a>
        </div>
    </header>

    <div class="container">
        <h1 class="hero-title">ONGs de Adoção e Proteção Animal</h1>

        <div class="ongs-grid">
            
            <!-- Card ONG 1 -->
            <div class="ong-card">
                <img src="fotos/ong_patas.jpg" alt="Logo da Patas Resgatadas" class="PatasResgatadas.png">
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
                        <a href="#" class="btn btn-primary" style="flex: 1; text-align: center;">Ajudar / Doar</a>
                        <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                    </div>
                </div>
            </div>

            <!-- Card ONG 2 -->
            <div class="ong-card">
                <img src="fotos/ong_amigo_fiel.jpg" alt="Logo do Instituto Amigo Fiel" class="AmigoFiel.png">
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
                        <a href="#" class="btn btn-primary" style="flex: 1; text-align: center;">Ajudar / Doar</a>
                        <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                    </div>
                </div>
            </div>

            <!-- Card ONG 3 -->
            <div class="ong-card">
                <img src="fotos/ong_sos_bichos.jpg" alt="Logo do SOS Bichos de Rua" class="SOSBichosdeRua.png">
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
                        <a href="#" class="btn btn-primary" style="flex: 1; text-align: center;">Ajudar / Doar</a>
                        <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                    </div>
                </div>
            </div>

            <!-- Card ONG 4 -->
            <div class="ong-card">
                <img src="fotos/ong_anjo_quatro_patas.jpg" alt="Logo da Anjos de 4 Patas" class="Anjosde4Patas.png">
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
                        <a href="#" class="btn btn-primary" style="flex: 1; text-align: center;">Ajudar / Doar</a>
                        <a href="index.php" class="btn btn-outline" style="flex: 1; text-align: center;">Ver Animais</a>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- Modal Login -->
    <div id="modalLogin" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharLogin()">&times;</span>
            <h3 style="margin-bottom: 20px; text-align: center;">Entrar no Sistema</h3>

            <!-- Botão do Google -->
            <div style="display: flex; justify-content: center; width: 100%;">
                <div id="botao-google-login"></div>
            </div>

            <div class="divisor-ou">
                <span>OU COM E-MAIL E SENHA</span>
            </div>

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
                <p style="font-size: 13px; color: var(--text-muted);">Ainda não tem conta? <a href="cadastro.php" style="color: var(--secondary); text-decoration: underline;">Cadastre-se aqui</a></p>
            </div>
        </div>
    </div>

    <script>
        let googleLoginInicializado = false;

        function abrirLogin() { 
            document.getElementById('modalLogin').style.display = 'flex'; 
            
            // Carrega o botão do Google na abertura do modal
            if (!googleLoginInicializado && typeof google !== 'undefined') {
                google.accounts.id.initialize({
                    client_id: "SEU_CLIENT_ID_DO_GOOGLE.apps.googleusercontent.com",
                    callback: tratarRespostaGoogle
                });

                google.accounts.id.renderButton(
                    document.getElementById("botao-google-login"),
                    { theme: "outline", size: "large", width: "100%", text: "signin_with" }
                );
                googleLoginInicializado = true;
            }
        }

        function fecharLogin() { 
            document.getElementById('modalLogin').style.display = 'none'; 
        }

        function tratarRespostaGoogle(response) {
            const tokenGoogle = response.credential;
            fetch('processar_google.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ credential: tokenGoogle })
            })
            .then(res => res.json())
            .then(data => {
                if(data.sucesso) {
                    window.location.reload();
                } else {
                    alert('Erro no login via Google: ' + data.mensagem);
                }
            });
        }

        // Validação com mensagens personalizadas em português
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