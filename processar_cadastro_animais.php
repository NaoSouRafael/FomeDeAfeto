<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Animal - Fome de Afeto</title>
    <link rel="stylesheet" href="css/global.css">

    <style>
        .form-container {
            max-width: 720px;
            width: 92%;
            margin: 36px auto;
            padding: 32px;
            background-color: var(--bg-card, #ffffff);
            border-radius: 20px;
            box-shadow: var(--shadow, 0 4px 14px rgba(0,0,0,0.06));
            border: 1px solid var(--border-color, #E6E1D6);
        }

        .section-title {
            font-size: 16px;
            font-weight: 800;
            color: var(--primary, #2E7D32);
            margin-bottom: 14px;
            border-bottom: 2px solid var(--border-color, #E6E1D6);
            padding-bottom: 6px;
        }

        .field-row { 
            display: flex; 
            gap: 15px; 
        }

        .form-group {
            margin-bottom: 18px;
            display: flex;
            flex-direction: column;
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin-top: 6px;
            background: var(--bg-body, #FAF7F2);
            padding: 14px;
            border-radius: 12px;
            border: 1px solid var(--border-color, #E6E1D6);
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
            accent-color: var(--primary, #2E7D32);
        }

        .texto-ajuda {
            font-size: 12px;
            color: var(--text-muted, #607D8B);
            margin-top: 4px;
        }

        .preview-container {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .preview-img {
            width: 85px;
            height: 85px;
            object-fit: cover;
            border-radius: 10px;
            border: 1.5px solid var(--border-color, #E6E1D6);
        }

        @media (max-width: 600px) {
            .field-row { flex-direction: column; gap: 0; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Fome de Afeto</a>
        <div>
            <a href="index.php" class="btn btn-outline">Voltar ao Início</a>
        </div>
    </header>

    <div class="form-container">
        <h2 style="margin-bottom: 6px; color: var(--primary); font-size: 26px; font-weight: 800;">Cadastrar Animal para Adoção</h2>
        <p style="margin-bottom: 25px; color: var(--text-muted); font-size: 14px;">Preencha os detalhes do pet para publicá-lo na plataforma.</p>

        <form id="form-cadastro-animal" enctype="multipart/form-data">
            
            <!-- DADOS BÁSICOS -->
            <div class="section-title">Informações Principais</div>

            <div class="field-row">
                <div class="form-group" style="flex: 2;">
                    <label for="nome_pet">Nome do Animal *</label>
                    <input type="text" id="nome_pet" name="nome_pet" required placeholder="Ex: Thor, Mel, Pipoca">
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="especie">Espécie *</label>
                    <select id="especie" name="especie" required>
                        <option value="">Selecione...</option>
                        <option value="cachorro">Cachorro</option>
                        <option value="gato">Gato</option>
                        <option value="outro">Outro</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="raca">Raça</label>
                    <input type="text" id="raca" name="raca" placeholder="Ex: Vira-lata (SRD), Poodle">
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="sexo">Sexo *</label>
                    <select id="sexo" name="sexo" required>
                        <option value="">Selecione...</option>
                        <option value="macho">Macho</option>
                        <option value="femea">Fêmea</option>
                    </select>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="porte">Porte *</label>
                    <select id="porte" name="porte" required>
                        <option value="">Selecione...</option>
                        <option value="pequeno">Pequeno (Até 10kg)</option>
                        <option value="medio">Médio (10kg a 25kg)</option>
                        <option value="grande">Grande (Acima de 25kg)</option>
                    </select>
                </div>
            </div>

            <div class="field-row">
                <div class="form-group" style="flex: 1;">
                    <label for="idade_aproximada">Idade Aproximada *</label>
                    <select id="idade_aproximada" name="idade_aproximada" required>
                        <option value="">Selecione...</option>
                        <option value="filhote">Filhote (Até 1 ano)</option>
                        <option value="adulto">Adulto (1 a 7 anos)</option>
                        <option value="idoso">Idoso (7+ anos)</option>
                    </select>
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="cor">Cor Predominante *</label>
                    <input type="text" id="cor" name="cor" required placeholder="Ex: Caramelo, Preto, Branco e Marrom">
                </div>
            </div>

            <!-- SAÚDE E CUIDADOS -->
            <div class="section-title" style="margin-top: 15px;">Condições de Saúde</div>
            
            <div class="checkbox-group">
                <label class="checkbox-item">
                    <input type="checkbox" name="castrado" value="1"> Castrado(a)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="vacinado" value="1"> Vacinas em dia
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="desvermifugado" value="1"> Desvermifugado(a)
                </label>
                <label class="checkbox-item">
                    <input type="checkbox" name="necessidades_especiais" value="1" onchange="toggleNecessidadesEspeciais(this)"> Necessidades Especiais
                </label>
            </div>

            <div id="campo-detalhe-especial" class="form-group" style="display: none; margin-top: 12px;">
                <label for="detalhe_especial">Descreva a condição de saúde ou necessidade especial:</label>
                <input type="text" id="detalhe_especial" name="detalhe_especial" placeholder="Ex: Cegueira parcial, amputação de patinha, medicação contínua...">
            </div>

            <!-- HISTÓRIA E COMPORTAMENTO -->
            <div class="section-title" style="margin-top: 25px;">Perfil & História</div>

            <div class="form-group">
                <label for="descricao">Sobre o Animal (História e Temperamento) *</label>
                <textarea id="descricao" name="descricao" rows="4" required placeholder="Conte um pouco sobre a personalidade dele(a). É dócil? Convive bem com outros animais/crianças? Qual é a sua história?"></textarea>
                <span class="texto-ajuda">Descrições bem detalhadas aumentam bastante as chances de adoção responsável!</span>
            </div>

            <!-- FOTOS -->
            <div class="section-title" style="margin-top: 15px;">Fotos do Pet</div>

            <div class="form-group">
                <label for="fotos">Fotos (Selecione 1 ou mais) *</label>
                <input type="file" id="fotos" name="fotos[]" accept="image/png, image/jpeg, image/webp" multiple required onchange="previewImagens(this)">
                <span class="texto-ajuda">Envie imagens nítidas nos formatos .JPG, .PNG ou .WEBP (até 2MB cada).</span>
                
                <div id="container-preview" class="preview-container"></div>
            </div>

            <button type="submit" id="btn-publicar" class="btn btn-accent" style="width: 100%; margin-top: 25px; padding: 14px; font-size: 16px;">
                Publicar Animal para Adoção
            </button>

        </form>
    </div>

    <footer>
        <p><strong>🐾 Fome de Afeto</strong> — Plataforma de Adoção Responsável e Apoio às ONGs</p>
    </footer>

    <script>
        function toggleNecessidadesEspeciais(checkbox) {
            const campoEspecial = document.getElementById('campo-detalhe-especial');
            const inputDetalhe = document.getElementById('detalhe_especial');
            if (checkbox.checked) {
                campoEspecial.style.display = 'flex';
                inputDetalhe.setAttribute('required', 'required');
            } else {
                campoEspecial.style.display = 'none';
                inputDetalhe.removeAttribute('required');
                inputDetalhe.value = '';
            }
        }

        function previewImagens(input) {
            const previewContainer = document.getElementById('container-preview');
            previewContainer.innerHTML = '';

            if (input.files) {
                Array.from(input.files).forEach(file => {
                    if (file.type.match('image.*')) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            const img = document.createElement('img');
                            img.src = e.target.result;
                            img.className = 'preview-img';
                            previewContainer.appendChild(img);
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
        }

        document.getElementById('form-cadastro-animal').addEventListener('submit', async function(e) {
            e.preventDefault();

            const btn = document.getElementById('btn-publicar');
            const textoOriginal = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Publicando...';

            const formData = new FormData(this);

            try {
                const resposta = await fetch('processar_cadastro_animais.php', {
                    method: 'POST',
                    body: formData
                });

                const textoBruto = await resposta.text();
                let dados;

                try {
                    dados = JSON.parse(textoBruto);
                } catch (err) {
                    alert('Erro inesperado no servidor:\n' + textoBruto);
                    btn.disabled = false;
                    btn.textContent = textoOriginal;
                    return;
                }

                alert(dados.mensagem);

                if (dados.sucesso) {
                    window.location.href = 'index.php';
                } else {
                    btn.disabled = false;
                    btn.textContent = textoOriginal;
                }
            } catch (erro) {
                alert('Falha de conexão ao tentar cadastrar o animal.');
                btn.disabled = false;
                btn.textContent = textoOriginal;
            }
        });

        document.addEventListener('DOMContentLoaded', function() {
            const inputs = document.querySelectorAll('input, select, textarea');
            inputs.forEach(input => {
                input.addEventListener('input', () => input.setCustomValidity(''));
                input.addEventListener('change', () => input.setCustomValidity(''));
                input.addEventListener('invalid', function() {
                    if (this.validity.valueMissing) {
                        this.setCustomValidity('Por favor, preencha este campo.');
                    } else {
                        this.setCustomValidity('Por favor, informe este dado corretamente.');
                    }
                });
            });
        });
    </script>
</body>
</html>