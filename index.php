<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fome de Afeto - Conectando Adoções</title>
    <link rel="stylesheet" href="css/global.css">
    
    <!-- SDK Oficial do Google Login -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <style>
        /* Estilos específicos da Home */
        .search-box { display: flex; flex: 1; max-width: 420px; margin: 0 15px; }
        .search-box input { border-radius: var(--radius) 0 0 var(--radius); }
        .search-box button { border-radius: 0 var(--radius) var(--radius) 0; }

        .auth-buttons { display: flex; gap: 10px; }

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
        }

        .animal-desc { font-size: 14px; color: var(--text-muted); margin-bottom: 18px; flex: 1; }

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
        <a href="index.php" class="logo">🐾 Fome de Afeto</a>

        <form class="search-box" action="index.php" method="GET">
            <input type="text" name="busca" placeholder="Buscar por raça, porte, cor...">
            <button type="submit" class="btn btn-primary">🔎</button>
        </form>

        <div class="auth-buttons">
            <!-- Botão para acessar a aba de ONGs -->
            <a href="ongs.php" class="btn btn-primary">🏠 ONGs</a>
            
            <button class="btn btn-outline" onclick="abrirLogin()">Login</button>
            <a href="cadastroPessoas.php" class="btn btn-primary">Cadastrar</a>
        </div>
    </header>

    <div class="container">
        <h1 class="hero-title">Encontre seu novo CÃOpanheiro</h1>

        <div class="animals-grid">
            
            <div class="animal-card">
                <img src="fotos/bolt.jpg" alt="Foto do Bolt" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Bolt</h2>
                    <div class="animal-tags">
                        <span class="tag">Cachorro</span>
                        <span class="tag">Médio</span>
                        <span class="tag">Branco</span>
                        <span class="tag">Pastor Alemão Branco</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
                </div>
            </div>

            <div class="animal-card">
                <img src="fotos/cachorroLixeiro.png" alt="Foto do Cachorro Lixeiro" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Cachorro Lixeiro</h2>
                    <div class="animal-tags">
                        <span class="tag">Cachorro</span>
                        <span class="tag">Médio</span>
                        <span class="tag">Preto</span>
                        <span class="tag">Vira-Lata</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
                </div>
            </div>

            <div class="animal-card">
                <img src="fotos/rocky.png" alt="Foto do Rocky" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Rocky</h2>
                    <div class="animal-tags">
                        <span class="tag">Cachorro</span>
                        <span class="tag">Médio</span>
                        <span class="tag">Cinza</span>
                        <span class="tag">Vira-Lata</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
                </div>
            </div>

            <div class="animal-card">
                <img src="fotos/gatoCoraline.jpg" alt="Foto do Gato da Coraline" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Gato</h2>
                    <div class="animal-tags">
                        <span class="tag">Gato</span>
                        <span class="tag">Médio</span>
                        <span class="tag">Preto</span>
                        <span class="tag">Vira-Lata</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
                </div>
            </div>

            <div class="animal-card">
                <img src="fotos/gatoAlice.jpg" alt="Foto do Gato da Alice" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Gato Risonho</h2>
                    <div class="animal-tags">
                        <span class="tag">Gato</span>
                        <span class="tag">Grande</span>
                        <span class="tag">Rosa</span>
                        <span class="tag">British Shorthair</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
                </div>
            </div>

            <div class="animal-card">
                <img src="fotos/bingos.jpg" alt="Foto do Bingos" class="animal-img">
                <div class="animal-body">
                    <h2 class="animal-title">Bingos</h2>
                    <div class="animal-tags">
                        <span class="tag">Gato</span>
                        <span class="tag">Pequeno</span>
                        <span class="tag">Sem Pelo</span>
                        <span class="tag">Sphynx</span>
                    </div>
                    <p class="animal-desc">Dócil, brincalhão e vacinado. Adora crianças e outros animais.</p>
                    <a href="#" class="btn btn-primary" style="width: 100%;">Quero Adotar / Contato</a>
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
                <p style="font-size: 13px; color: var(--text-muted);">Ainda não tem conta? <a href="cadastroPessoas.php" style="color: var(--secondary); text-decoration: underline;">Cadastre-se aqui</a></p>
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