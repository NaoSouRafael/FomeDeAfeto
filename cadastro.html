<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro - Fome de Afeto</title>
    <link rel="stylesheet" href="css/global.css">
    
    <!-- SDK Oficial do Google Login -->
    <script src="https://accounts.google.com/gsi/client" async defer></script>

    <style>
        .form-container {
            max-width: 650px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--bg-card);
            border-radius: var(--radius);
            box-shadow: var(--shadow);
            border: 1px solid var(--border-color);
        }

        .tipo-cadastro {
            margin-bottom: 25px;
            padding: 15px;
            border-radius: var(--radius);
            background: #f1f3f5;
        }

        .field-row { display: flex; gap: 15px; }

        .campo-ong, .campo-comum, .campo-adm { display: none; }

        .texto-ajuda {
            font-size: 13px;
            color: var(--text-muted);
            margin-top: 4px;
            display: block;
        }

        .area-login-existente {
            text-align: center;
            margin-top: 20px;
            padding-top: 15px;
            border-top: 1px dashed var(--border-color);
        }

        .area-login-existente p {
            font-size: 14px;
            color: var(--text-muted);
            margin-bottom: 10px;
        }

        .divisor-ou {
            display: flex;
            align-items: center;
            text-align: center;
            margin: 20px 0;
            color: var(--text-muted);
            font-size: 12px;
        }
        .divisor-ou::before, .divisor-ou::after {
            content: ''; flex: 1; border-bottom: 1px solid var(--border-color);
        }
        .divisor-ou span { padding: 0 10px; }

        hr { border: 0; height: 1px; background: var(--border-color); margin: 25px 0; }
    </style>
</head>
<body>

    <header>
        <a href="index.html" class="logo">🐾 Fome de Afeto</a>
        <div>
            <a href="index.html" class="btn btn-outline">Voltar para a Home</a>
        </div>
    </header>

    <div class="form-container">
        <h2 style="margin-bottom: 20px; color: var(--primary);">Criar Nova Conta</h2>

        <!-- Cadastro Rápido com Google -->
        <div style="display: flex; justify-content: center; width: 100%;">
            <div id="botao-google-cadastro"></div>
        </div>

        <div class="divisor-ou">
            <span>OU PREENCHA OS DADOS MANUALMENTE</span>
        </div>

        <form action="processar_cadastro.php" method="POST" enctype="multipart/form-data">

            <div class="tipo-cadastro">
                <label for="tipo_usuario">Qual tipo de cadastro você quer?</label>
                <select id="tipo_usuario" name="tipo_usuario" onchange="alternarPerfil()" required>
                    <option value="comum">Usuário Comum (Adotante/Tutor)</option>
                    <option value="ong">ONG / Abrigo de Animais</option>
                    <option value="adm">Administrador da Plataforma</option>
                </select>
            </div>
            
            <div class="form-group">
                <label for="email">E-mail de Contato:</label>
                <input type="email" id="email" name="email" required placeholder="seuemail@exemplo.com">
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="senha">Senha:</label>
                    <div style="display: flex; align-items: center; gap: 8px;">
                        <input type="password" id="senha" name="senha" required style="flex: 1;">
                        <button type="button" id="toggle-senha" class="btn btn-outline" onclick="alternarSenha()" style="padding: 8px 10px; white-space: nowrap;">Mostrar</button>
                    </div>
                </div>
                <!-- Rótulo alterado via JS conforme perfil -->
                <div id="campo-nome" class="form-group" style="flex: 1;">
                    <label id="label-nome" for="nome">Seu Nome Completo:</label>
                    <input type="text" id="nome" name="nome">
                </div>
            </div>

            <div id="campo-telefone" class="form-group">
                <label for="telefone">Telefone / WhatsApp para Contato:</label>
                <input type="tel" id="telefone" name="telefone" placeholder="(00) 00000-0000" maxlength="15" oninput="mascaraTelefone(this)">
            </div>

            <!-- Campos Específicos da ONG -->
            <div id="secao-ong" class="campo-ong">
                <div class="form-group">
                    <label for="cnpj">CNPJ da ONG:</label>
                    <input type="text" id="cnpj" name="cnpj" placeholder="00.000.000/0001-00">
                </div>
                <div class="form-group">
                    <label for="chave_pix">Chave PIX (para receber doações diretas):</label>
                    <input type="text" id="chave_pix" name="chave_pix" placeholder="CPF, CNPJ, E-mail ou Aleatória">
                    <span class="texto-ajuda">Esta chave ficará visível no seu perfil para doadores da comunidade.</span>
                </div>
            </div>

            <!-- Redes Sociais da ONG -->
            <div id="campo-redes-sociais" class="form-group">
                <label for="redes_sociais">Link das Redes Sociais (Instagram / Facebook):</label>
                <input type="url" id="redes_sociais" name="redes_sociais" placeholder="https://instagram.com/suaong">
            </div>

            <!-- Campo de Foto -->
            <div id="campo-foto" class="form-group">
                <label id="label-foto" for="foto">Foto de Perfil:</label>
                <input type="file" id="foto" name="foto" accept="image/png, image/jpeg">
                <span id="ajuda-foto" class="texto-ajuda">Formatos aceitos: apenas .JPG ou .PNG.</span>
            </div>

            <hr>

            <!-- Preferências de Notificação para Usuário Comum -->
            <div id="secao-preferencias" class="campo-comum">
                <h3 style="margin-bottom: 5px;">Preferências de Notificação (Opcional. Você pode fazer depois)</h3>
                <p style="margin-bottom: 15px; color: var(--text-muted);"><small>Avisaremos por e-mail quando um bichinho com estas características for cadastrado por uma ONG!</small></p>

                <div class="field-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_especie">Espécie:</label>
                        <select id="pref_especie" name="pref_especie">
                            <option value="">Qualquer Espécie</option>
                            <option value="cachorro">Cachorro</option>
                            <option value="gato">Gato</option>
                        </select>
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_porte">Porte/Tamanho:</label>
                        <select id="pref_porte" name="pref_porte">
                            <option value="">Qualquer Porte</option>
                            <option value="Pequeno">Pequeno</option>
                            <option value="Médio">Médio</option>
                            <option value="Grande">Grande</option>
                        </select>
                    </div>
                </div>

                <div class="field-row">
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_raca">Raça:</label>
                        <input type="text" id="pref_raca" name="pref_raca" placeholder="Ex: Vira-lata, Poodle">
                    </div>
                    <div class="form-group" style="flex: 1;">
                        <label for="pref_cor">Cor Predominante:</label>
                        <input type="text" id="pref_cor" name="pref_cor" placeholder="Ex: Preto, Caramelo">
                    </div>
                </div>
            </div>

            <!-- Mensagem para ADM -->
            <div id="secao-adm" class="campo-adm">
                <p style="color: var(--text-muted);"><small>O perfil de Administrador tem privilégios de gestão. Serão registrados apenas seus dados de acesso.</small></p>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 15px; padding: 12px;">
                Finalizar Cadastro
            </button>

            <!-- Botão de Login Alternativo -->
            <div class="area-login-existente">
                <p>Já tem uma conta?</p>
                <a href="index.html" class="btn btn-outline" style="width: 100%;">Já tenho uma conta, faça o login</a>
            </div>

        </form>
    </div>

    <script>
        // 1. INTEGRAÇÃO COM GOOGLE CADASTRO
        window.onload = function () {
            if (typeof google !== 'undefined') {
                google.accounts.id.initialize({
                    client_id: "SEU_CLIENT_ID_DO_GOOGLE.apps.googleusercontent.com",
                    callback: tratarRespostaGoogle
                });

                google.accounts.id.renderButton(
                    document.getElementById("botao-google-cadastro"),
                    { theme: "outline", size: "large", width: "100%", text: "signup_with" }
                );
            }
        };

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
                    window.location.href = 'index.html';
                } else {
                    alert('Erro no cadastro via Google: ' + data.mensagem);
                }
            });
        }

        // 2. MÁSCARA AUTOMÁTICA DE TELEFONE
        function mascaraTelefone(input) {
            let valor = input.value.replace(/\D/g, "");
            
            if (valor.length > 11) valor = valor.slice(0, 11);

            if (valor.length > 10) {
                valor = valor.replace(/^(\d{2})(\d{5})(\d{4})$/, "($1) $2-$3");
            } else if (valor.length > 5) {
                valor = valor.replace(/^(\d{2})(\d{4})(\d{0,4})$/, "($1) $2-$3");
            } else if (valor.length > 2) {
                valor = valor.replace(/^(\d{2})(\d{0,5})$/, "($1) $2");
            } else if (valor.length > 0) {
                valor = valor.replace(/^(\d*)/, "($1");
            }

            input.value = valor;
        }

        // 3. MOSTRAR / OCULTAR SENHA
        function alternarSenha() {
            const inputSenha = document.getElementById('senha');
            const botaoSenha = document.getElementById('toggle-senha');

            if (inputSenha.type === 'password') {
                inputSenha.type = 'text';
                botaoSenha.textContent = 'Ocultar';
            } else {
                inputSenha.type = 'password';
                botaoSenha.textContent = 'Mostrar';
            }
        }

        // 4. MENSAGENS DE VALIDAÇÃO EM PORTUGUÊS
        function aplicarAvisosEmPortugues() {
            const inputs = document.querySelectorAll('input, select');
            
            inputs.forEach(input => {
                input.addEventListener('input', () => input.setCustomValidity(''));
                input.addEventListener('change', () => input.setCustomValidity(''));

                input.addEventListener('invalid', function() {
                    if (this.validity.valueMissing) {
                        this.setCustomValidity('Por favor, preencha este campo.');
                    } else if (this.validity.typeMismatch && this.type === 'email') {
                        this.setCustomValidity('Por favor, informe um endereço de e-mail válido (ex: nome@dominio.com).');
                    } else if (this.validity.typeMismatch && this.type === 'url') {
                        this.setCustomValidity('Por favor, informe um link válido (ex: https://instagram.com/perfil).');
                    } else {
                        this.setCustomValidity('Por favor, preencha este campo corretamente.');
                    }
                });
            });
        }

        // 5. CONTROLE DINÂMICO DE PERFIL (COMUM / ONG / ADM)
        function alternarPerfil() {
            const tipo = document.getElementById('tipo_usuario').value;
            
            const campoNome = document.getElementById('campo-nome');
            const labelNome = document.getElementById('label-nome');
            const campoTelefone = document.getElementById('campo-telefone');
            const secaoOng = document.getElementById('secao-ong');
            const secaoPref = document.getElementById('secao-preferencias');
            const campoRedes = document.getElementById('campo-redes-sociais');
            const campoFoto = document.getElementById('campo-foto');
            const labelFoto = document.getElementById('label-foto');
            const ajudaFoto = document.getElementById('ajuda-foto');
            const secaoAdm = document.getElementById('secao-adm');

            const inputNome = document.getElementById('nome');
            const inputTelefone = document.getElementById('telefone');
            const inputFoto = document.getElementById('foto');

            campoNome.style.display = 'block';
            campoTelefone.style.display = 'none';
            secaoOng.style.display = 'none';
            secaoPref.style.display = 'none';
            campoRedes.style.display = 'none';
            campoFoto.style.display = 'none';
            secaoAdm.style.display = 'none';

            inputNome.removeAttribute('required');
            inputTelefone.removeAttribute('required');
            inputFoto.removeAttribute('required');

            if (tipo === 'comum') {
                labelNome.innerText = 'Seu Nome Completo:';
                labelFoto.innerText = 'Foto de Perfil (Opcional):';
                ajudaFoto.innerText = 'Formatos aceitos: apenas .JPG ou .PNG (opcional).';

                campoTelefone.style.display = 'block';
                secaoPref.style.display = 'block';
                campoFoto.style.display = 'block';

                inputNome.setAttribute('required', 'required');
                inputTelefone.setAttribute('required', 'required');

            } else if (tipo === 'ong') {
                labelNome.innerText = 'Razão Social / Nome da ONG:';
                labelFoto.innerText = 'Logotipo ou Foto do Abrigo (Obrigatório):';
                ajudaFoto.innerText = 'Formatos aceitos: apenas .JPG ou .PNG.';

                campoTelefone.style.display = 'block';
                secaoOng.style.display = 'block';
                campoRedes.style.display = 'block';
                campoFoto.style.display = 'block';

                inputNome.setAttribute('required', 'required');
                inputTelefone.setAttribute('required', 'required');
                inputFoto.setAttribute('required', 'required');

            } else if (tipo === 'adm') {
                labelNome.innerText = 'Nome do Administrador:';
                secaoAdm.style.display = 'block';
                inputNome.setAttribute('required', 'required');
            }
        }

        alternarPerfil();
        aplicarAvisosEmPortugues();
    </script>
</body>
</html>