<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Animal - Fome de Afeto</title>
    <link rel="stylesheet" href="css/global.css">

    <style>
        .form-container {
            max-width: 700px;
            margin: 40px auto;
            padding: 30px;
            background-color: var(--bg-card, #ffffff);
            border-radius: var(--radius, 12px);
            box-shadow: var(--shadow, 0 4px 12px rgba(0,0,0,0.08));
            border: 1px solid var(--border-color, #e0e0e0);
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--primary, #2e7d32);
            margin-bottom: 12px;
            border-bottom: 2px solid var(--border-color, #e0e0e0);
            padding-bottom: 4px;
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

        .form-group label {
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 6px;
            color: #333;
        }

        .form-group input, 
        .form-group select, 
        .form-group textarea {
            padding: 10px 12px;
            border: 1px solid var(--border-color, #ccc);
            border-radius: 6px;
            font-size: 14px;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-group input:focus, 
        .form-group select:focus, 
        .form-group textarea:focus {
            border-color: var(--primary, #2e7d32);
        }

        .checkbox-group {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 10px;
            margin-top: 6px;
            background: #f8f9fa;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid var(--border-color, #e0e0e0);
        }

        .checkbox-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 14px;
            cursor: pointer;
        }

        .checkbox-item input[type="checkbox"] {
            width: 16px;
            height: 16px;
            cursor: pointer;
        }

        .texto-ajuda {
            font-size: 12px;
            color: var(--text-muted, #6c757d);
            margin-top: 4px;
        }

        .preview-container {
            display: flex;
            gap: 10px;
            margin-top: 10px;
            flex-wrap: wrap;
        }

        .preview-img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 6px;
            border: 1px solid #ccc;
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
            <a href="painel_ong.php" class="btn btn-outline">Voltar ao Painel</a>
        </div>
    </header>

    <div class="form-container">
        <h2 style="margin-bottom: 8px; color: var(--primary, #2e7d32);">Cadastrar Animal para Adoção</h2>
        <p style="margin-bottom: 25px; color: var(--text-muted, #6c757d); font-size: 14px;">Preencha os detalhes do pet para publicá-lo na plataforma.</p>

        <form action="processar_cadastro_animal.php" method="POST" enctype="multipart/form-data">
            
            <!-- DADOS BÁSICOS -->
            <div class="section-title">Informações Principais</div>

            <div class="field-row">
                <div class="form-group" style="flex: 2;">
                    <label for="nome_pet">Nome do Animal *</label>
                    <input type="text" id="nome_pet" name="nome_pet" required placeholder="Ex: Thor, Mel, Pipoca">
                </div>

                <div class="form-group" style="flex: 1;">
                    <label for="especie">Espécie *</label>
                    <select id="especie" name="especie" required onchange="atualizarRacas()">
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
                <input type="file" id="fotos" name="fotos[]" accept="image/png, image/jpeg" multiple required onchange="previewImagens(this)">
                <span class="texto-ajuda">Envie imagens nítidas nos formatos .JPG ou .PNG.</span>
                
                <div id="container-preview" class="preview-container"></div>
            </div>

            <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 25px; padding: 12px; font-size: 16px;">
                Publicar Animal para Adoção
            </button>

        </form>
    </div>

    <script>
        // 1. ABRIR E FECHAR CAMPO DE NECESSIDADES ESPECIAIS
        function toggleNecessidadesEspeciais(checkbox) {
            const campoEspecial = document.getElementById('campo-detalhe-especial');
            if (checkbox.checked) {
                campoEspecial.style.display = 'block';
            } else {
                campoEspecial.style.display = 'none';
                document.getElementById('detalhe_especial').value = '';
            }
        }

        // 2. PRÉ-VISUALIZAÇÃO DAS FOTOS SELECIONADAS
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

        // 3. MENSAGENS DE VALIDAÇÃO NATIVAS EM PORTUGUÊS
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