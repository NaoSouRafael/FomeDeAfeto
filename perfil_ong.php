<?php
session_start();
require_once 'banco/conexao.php';

$ong_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

if ($ong_id <= 0) {
    header('Location: ongs.php');
    exit;
}

$stmtOng = $pdo->prepare("SELECT id, nome, email, telefone, cnpj, chave_pix, redes_sociais, foto_url FROM usuarios WHERE id = :id AND tipo = 'ong' LIMIT 1");
$stmtOng->execute([':id' => $ong_id]);
$ong = $stmtOng->fetch();

if (!$ong) {
    echo "<script>alert('ONG não encontrada.'); window.location.href = 'ongs.php';</script>";
    exit;
}

$stmtPets = $pdo->prepare("SELECT * FROM animais WHERE cadastrado_por = :id AND status != 'adotado' ORDER BY criado_em DESC");
$stmtPets->execute([':id' => $ong_id]);
$animais_ong = $stmtPets->fetchAll();

$usuario_id     = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
$usuario_logado = $_SESSION['usuario_nome'] ?? null;
$tipo_usuario   = $_SESSION['usuario_tipo'] ?? null;
$eh_dona_ong    = ($usuario_id > 0 && $usuario_id === $ong_id);
$logo_ong       = !empty($ong['foto_url']) ? $ong['foto_url'] : 'fotos/PatasResgatadas.png';

function extrairListaFotos($raw_foto) {
    if (empty($raw_foto)) return ['fotos/bolt.jpg'];
    if (strpos($raw_foto, '|') !== false) {
        return array_filter(explode('|', $raw_foto));
    }
    if (strpos($raw_foto, 'data:image') === 0) {
        return [$raw_foto];
    }
    $lista = array_filter(explode(',', $raw_foto));
    return !empty($lista) ? $lista : ['fotos/bolt.jpg'];
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($ong['nome']) ?> - Patas Conectadas</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .container { max-width: 1120px; width: 100%; margin: 32px auto; padding: 0 20px; }

        .ong-profile-header {
            background-color: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: var(--shadow);
            padding: 28px;
            display: flex;
            gap: 28px;
            align-items: center;
            margin-bottom: 35px;
        }

        .ong-profile-logo {
            width: 180px;
            height: 180px;
            border-radius: 14px;
            object-fit: contain;
            padding: 12px;
            border: 2px solid var(--border-color);
            background-color: #FFFFFF;
            flex-shrink: 0;
        }

        .ong-profile-info { flex: 1; }
        .ong-profile-info h1 { font-size: 28px; font-weight: 800; margin-bottom: 8px; color: var(--text-main); }

        .ong-badges { display: flex; gap: 8px; flex-wrap: wrap; margin-bottom: 14px; }
        .tag {
            font-size: 12px; background-color: #E8F5E9; color: var(--secondary);
            font-weight: 700; padding: 4px 12px; border-radius: 20px;
            text-transform: capitalize;
        }
        .tag-processo { background-color: #fff3e0; color: #ef6c00; }

        .ong-contact-box {
            background: var(--bg-body);
            padding: 14px 18px;
            border-radius: 12px;
            border: 1px solid var(--border-color);
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 10px;
            font-size: 14px;
        }

        .section-heading {
            font-size: 22px;
            font-weight: 800;
            margin-bottom: 20px;
            color: var(--text-main);
            border-bottom: 2px solid var(--border-color);
            padding-bottom: 8px;
        }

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
            transition: transform 0.2s, box-shadow 0.2s;
            cursor: pointer;
        }

        .animal-card:hover {
            transform: translateY(-4px);
            box-shadow: var(--shadow-hover);
        }

        .animal-img-wrapper { position: relative; }
        .animal-img { width: 100%; height: 220px; object-fit: cover; background-color: #eee; display: block; }
        .badge-fotos {
            position: absolute; bottom: 10px; right: 10px;
            background: rgba(0,0,0,0.7); color: #fff;
            font-size: 11px; font-weight: 700; padding: 4px 10px; border-radius: 12px;
        }

        .animal-body { padding: 20px; display: flex; flex-direction: column; flex: 1; }
        .animal-title { font-size: 21px; font-weight: 800; margin-bottom: 8px; }
        .animal-tags { display: flex; gap: 6px; flex-wrap: wrap; margin-bottom: 12px; }
        .animal-desc {
            font-size: 14px; color: var(--text-muted); margin-bottom: 18px; flex: 1;
            display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden;
        }

        .modal {
            display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%;
            background-color: rgba(0,0,0,0.65); justify-content: center; align-items: center;
            z-index: 1000; padding: 16px;
        }
        .modal-content {
            background-color: var(--bg-card); padding: 26px; border-radius: var(--radius);
            width: 100%; max-width: 860px; max-height: 92vh; overflow-y: auto;
            position: relative; box-shadow: var(--shadow-hover);
        }
        .close-btn { position: absolute; top: 14px; right: 18px; cursor: pointer; font-size: 26px; color: var(--text-muted); line-height: 1; z-index: 10; }

        .pet-detail-gallery {
            background: #141414;
            border-radius: 12px;
            padding: 12px;
            text-align: center;
            margin-bottom: 22px;
        }

        .pet-detail-gallery img.main-photo {
            max-width: 100%;
            max-height: 62vh;
            width: auto;
            height: auto;
            object-fit: contain;
            border-radius: 6px;
            display: block;
            margin: 0 auto;
        }

        .gallery-thumbs {
            display: flex; gap: 8px; justify-content: center; flex-wrap: wrap; margin-top: 12px;
        }

        .gallery-thumbs img {
            width: 60px; height: 60px; object-fit: cover; border-radius: 6px;
            cursor: pointer; opacity: 0.6; border: 2px solid transparent;
        }
        .gallery-thumbs img.active, .gallery-thumbs img:hover { opacity: 1; border-color: #4caf50; }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(175px, 1fr));
            gap: 12px;
            margin: 16px 0;
        }
        .info-item {
            background: var(--bg-body); padding: 10px 14px; border-radius: 10px;
            border: 1px solid var(--border-color); font-size: 13px;
        }
        .info-item strong {
            display: block; color: var(--text-muted); font-size: 11px;
            text-transform: uppercase; margin-bottom: 3px;
        }

        .health-badges { display: flex; gap: 8px; flex-wrap: wrap; margin: 14px 0; }
        .health-pill { font-size: 13px; padding: 5px 12px; border-radius: 20px; font-weight: 700; }
        .health-yes { background: #e8f5e9; color: #2e7d32; }
        .health-no  { background: #f1f3f5; color: #868e96; }
        .health-warn { background: #fff3e0; color: #e65100; }

        @media (max-width: 680px) {
            .ong-profile-header { flex-direction: column; text-align: center; }
            .ong-badges { justify-content: center; }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="ongs.php" class="btn btn-outline">← Todas as ONGs</a>
            <a href="index.php" class="btn btn-primary">🐾 Início</a>
            <?php if ($usuario_logado): ?>
                <?php include 'includes/header_usuario.php'; ?>
            <?php endif; ?>
        </div>
    </header>

    <div class="container">

        <div class="ong-profile-header">
            <img src="<?= htmlspecialchars($logo_ong) ?>" alt="Logo de <?= htmlspecialchars($ong['nome']) ?>" class="ong-profile-logo">
            <div class="ong-profile-info">
                <h1><?= htmlspecialchars($ong['nome']) ?></h1>
                <div class="ong-badges">
                    <span class="tag">ONG Verificada</span>
                    <span class="tag"><?= count($animais_ong) ?> pet(s) aguardando adoção</span>
                    <?php if (!empty($ong['cnpj'])): ?>
                        <span class="tag">CNPJ: <?= htmlspecialchars($ong['cnpj']) ?></span>
                    <?php endif; ?>
                </div>

                <div class="ong-contact-box">
                    <div>
                        <strong>💚 Chave PIX para Doação:</strong><br>
                        <span style="color: #2e7d32; font-weight: 800;">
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
                            <a href="<?= htmlspecialchars($ong['redes_sociais']) ?>" target="_blank" style="color: var(--primary); font-weight: 700; text-decoration: underline;">Acessar página</a>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <h2 class="section-heading">Animais sob cuidado de <?= htmlspecialchars($ong['nome']) ?></h2>

        <div class="animals-grid">
            <?php if (!empty($animais_ong)): ?>
                <?php foreach ($animais_ong as $pet): ?>
                    <?php
                        $lista_fotos = extrairListaFotos($pet['foto_url'] ?? '');
                        $foto_principal = $lista_fotos[0];

                        $dados_pet_json = htmlspecialchars(json_encode([
                            'id'                     => (int)$pet['id'],
                            'nome'                   => $pet['nome'],
                            'especie'                => $pet['especie'],
                            'raca'                   => $pet['raca'] ?: 'SRD (Sem Raça Definida)',
                            'sexo'                   => $pet['sexo'],
                            'porte'                  => $pet['porte'],
                            'idade_aproximada'       => $pet['idade_aproximada'],
                            'cor'                    => $pet['cor'],
                            'castrado'               => (int)$pet['castrado'],
                            'vacinado'               => (int)$pet['vacinado'],
                            'desvermifugado'         => (int)$pet['desvermifugado'],
                            'necessidades_especiais' => (int)$pet['necessidades_especiais'],
                            'detalhe_especial'       => $pet['detalhe_especial'] ?? '',
                            'descricao'              => $pet['descricao'],
                            'fotos'                  => array_values($lista_fotos),
                            'responsavel'            => $ong['nome'],
                            'telefone'               => $ong['telefone'] ?? 'Não informado',
                            'email'                  => $ong['email']
                        ]), ENT_QUOTES, 'UTF-8');
                    ?>
                    <div class="animal-card" onclick='abrirDetalhesPet(<?= $dados_pet_json ?>)'>
                        <div class="animal-img-wrapper">
                            <img src="<?= htmlspecialchars($foto_principal) ?>" alt="Foto de <?= htmlspecialchars($pet['nome']) ?>" class="animal-img">
                            <?php if (count($lista_fotos) > 1): ?>
                                <span class="badge-fotos">📷 <?= count($lista_fotos) ?> fotos</span>
                            <?php endif; ?>
                        </div>
                        <div class="animal-body">
                            <h3 class="animal-title"><?= htmlspecialchars($pet['nome']) ?></h3>
                            <div class="animal-tags">
                                <?php if (($pet['status'] ?? '') === 'em_processo'): ?>
                                    <span class="tag tag-processo">Em Processo de Adoção</span>
                                <?php endif; ?>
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

                            <div style="display: flex; flex-direction: column; gap: 8px;">
                                <button type="button" class="btn btn-outline" style="width: 100%;">
                                    Ver Ficha Completa & Fotos
                                </button>

                                <?php if (!$eh_dona_ong): ?>
                                    <?php if ($usuario_id > 0): ?>
                                        <a href="chat.php?animal_id=<?= $pet['id'] ?>&contato_id=<?= $ong_id ?>" onclick="event.stopPropagation();" class="btn btn-accent" style="width: 100%;">
                                            💬 Mandar Mensagem (Adotar)
                                        </a>
                                    <?php else: ?>
                                        <a href="index.php" onclick="event.stopPropagation();" class="btn btn-accent" style="width: 100%;">
                                            💬 Entre para Conversar
                                        </a>
                                    <?php endif; ?>
                                <?php endif; ?>
                            </div>

                            <?php if ($eh_dona_ong || $tipo_usuario === 'adm'): ?>
                                <div onclick="event.stopPropagation();" style="margin-top: 10px; padding-top: 10px; border-top: 1px solid var(--border-color); display: flex; flex-direction: column; gap: 6px;">
                                    <div style="display: flex; gap: 6px;">
                                        <a href="editar_animal.php?id=<?= $pet['id'] ?>&origem=perfil_ong.php?id=<?= $ong_id ?>" class="btn btn-outline" style="flex: 1; font-size: 12px; padding: 7px 10px;">
                                            ✏️ Editar
                                        </a>

                                        <form action="marcar_adotado.php" method="POST" style="flex: 1; margin: 0;" onsubmit="return confirm('Confirmar que <?= htmlspecialchars(addslashes($pet['nome'])) ?> foi adotado(a)?');">
                                            <input type="hidden" name="animal_id" value="<?= $pet['id'] ?>">
                                            <input type="hidden" name="origem" value="perfil_ong.php?id=<?= $ong_id ?>">
                                            <button type="submit" class="btn btn-primary" style="width: 100%; font-size: 12px; padding: 7px 10px;">
                                                🎉 Adotado!
                                            </button>
                                        </form>
                                    </div>

                                    <form action="excluir_animal.php" method="POST" style="margin: 0;" onsubmit="return confirm('Tem certeza que deseja excluir esta postagem permanentemente?');">
                                        <input type="hidden" name="animal_id" value="<?= $pet['id'] ?>">
                                        <input type="hidden" name="origem" value="perfil_ong.php?id=<?= $ong_id ?>">
                                        <button type="submit" class="btn btn-outline" style="width: 100%; color: #d32f2f; border-color: #d32f2f; font-size: 12px; padding: 6px 10px;">
                                            🗑️ Excluir Postagem
                                        </button>
                                    </form>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 35px; background: var(--bg-card); border-radius: var(--radius); border: 1px solid var(--border-color);">
                    <p style="color: var(--text-muted); font-size: 15px;">Esta ONG não possui animais aguardando adoção no momento.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <div id="modalDetalhesPet" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="fecharDetalhesPet()">&times;</span>

            <div class="pet-detail-gallery">
                <img id="detalhe-foto-principal" src="" alt="Foto em resolução original" class="main-photo">
                <div id="detalhe-thumbs" class="gallery-thumbs"></div>
                <a id="detalhe-abrir-aba" href="#" target="_blank" style="display: inline-block; margin-top: 8px; color: #a5d6a7; font-size: 12px; text-decoration: underline;">
                    🔍 Abrir imagem em tamanho real em nova aba
                </a>
            </div>

            <h2 id="detalhe-nome" style="font-size: 28px; font-weight: 800; color: var(--primary); margin-bottom: 6px;"></h2>

            <div class="info-grid">
                <div class="info-item"><strong>Espécie</strong><span id="detalhe-especie"></span></div>
                <div class="info-item"><strong>Raça</strong><span id="detalhe-raca"></span></div>
                <div class="info-item"><strong>Sexo</strong><span id="detalhe-sexo"></span></div>
                <div class="info-item"><strong>Porte</strong><span id="detalhe-porte"></span></div>
                <div class="info-item"><strong>Idade Aproximada</strong><span id="detalhe-idade"></span></div>
                <div class="info-item"><strong>Cor Predominante</strong><span id="detalhe-cor"></span></div>
            </div>

            <h4 style="font-size: 14px; margin-top: 14px; color: var(--text-main);">Condições de Saúde:</h4>
            <div id="detalhe-saude" class="health-badges"></div>
            <div id="detalhe-especial-box" style="display: none; background: #fff3e0; border-left: 4px solid #ef6c00; padding: 10px 14px; border-radius: 6px; font-size: 14px; margin-bottom: 14px;">
                <strong>Necessidade Especial:</strong> <span id="detalhe-especial-texto"></span>
            </div>

            <h4 style="font-size: 14px; margin-top: 16px; margin-bottom: 6px; color: var(--text-main);">Sobre o Animal (História e Temperamento):</h4>
            <p id="detalhe-descricao" style="font-size: 14px; color: var(--text-muted); line-height: 1.6; white-space: pre-line; background: var(--bg-body); padding: 14px; border-radius: 10px; border: 1px solid var(--border-color); margin-bottom: 18px;"></p>

            <div style="background: #E8F5E9; padding: 16px; border-radius: 10px; font-size: 14px; line-height: 1.8;">
                <h4 style="margin-bottom: 6px; color: var(--secondary);">Quero Adotar — Contato da ONG 🐾</h4>
                <p><strong>ONG Responsável:</strong> <span id="detalhe-responsavel"></span></p>
                <p><strong>Telefone / WhatsApp:</strong> <span id="detalhe-telefone"></span></p>
                <p><strong>E-mail:</strong> <span id="detalhe-email"></span></p>

                <a id="detalhe-btn-chat" href="#" class="btn btn-accent" style="margin-top: 12px; width: 100%; display: none; font-size: 15px; padding: 12px;">
                    💬 Conversar no Chat sobre este Animal
                </a>
            </div>
        </div>
    </div>

    <?php if ($usuario_logado): ?>
        <a href="cadastroAnimais.html" class="fab-add-pet" title="Cadastrar novo animal para adoção">
            <span class="fab-icon">+</span>
            <span>Adicionar Pet</span>
        </a>
    <?php endif; ?>

    <footer>
        <p><strong>🐾 Patas Conectadas</strong> — Plataforma de Adoção Responsável e Apoio às ONGs</p>
        <p style="margin-top: 4px; font-size: 12px;">Adotar é um ato de amor e responsabilidade.</p>
        <?php include 'includes/modal_relato.php'; ?>
    </footer>

    <script>
        const meuUsuarioId = <?= (int)$usuario_id ?>;
        const donoOngId    = <?= (int)$ong_id ?>;

        const mapTextos = {
            cachorro: 'Cachorro', gato: 'Gato', outro: 'Outro',
            macho: 'Macho', femea: 'Fêmea',
            pequeno: 'Pequeno (Até 10kg)', medio: 'Médio (10kg a 25kg)', grande: 'Grande (Acima de 25kg)',
            filhote: 'Filhote (Até 1 ano)', adulto: 'Adulto (1 a 7 anos)', idoso: 'Idoso (7+ anos)'
        };

        function abrirDetalhesPet(pet) {
            document.getElementById('detalhe-nome').textContent = pet.nome;
            document.getElementById('detalhe-especie').textContent = mapTextos[pet.especie] || pet.especie;
            document.getElementById('detalhe-raca').textContent = pet.raca;
            document.getElementById('detalhe-sexo').textContent = mapTextos[pet.sexo] || pet.sexo;
            document.getElementById('detalhe-porte').textContent = mapTextos[pet.porte] || pet.porte;
            document.getElementById('detalhe-idade').textContent = mapTextos[pet.idade_aproximada] || pet.idade_aproximada || 'Não informada';
            document.getElementById('detalhe-cor').textContent = pet.cor;
            document.getElementById('detalhe-descricao').textContent = pet.descricao;

            const saudeContainer = document.getElementById('detalhe-saude');
            saudeContainer.innerHTML = `
                <span class="health-pill ${pet.castrado ? 'health-yes' : 'health-no'}">${pet.castrado ? '✔ Castrado(a)' : '✖ Não castrado(a)'}</span>
                <span class="health-pill ${pet.vacinado ? 'health-yes' : 'health-no'}">${pet.vacinado ? '✔ Vacinas em dia' : '✖ Vacinas pendentes'}</span>
                <span class="health-pill ${pet.desvermifugado ? 'health-yes' : 'health-no'}">${pet.desvermifugado ? '✔ Desvermifugado(a)' : '✖ Não desvermifugado(a)'}</span>
                ${pet.necessidades_especiais ? '<span class="health-pill health-warn">⚠️ Necessidades Especiais</span>' : ''}
            `;

            const boxEspecial = document.getElementById('detalhe-especial-box');
            if (pet.necessidades_especiais && pet.detalhe_especial) {
                document.getElementById('detalhe-especial-texto').textContent = pet.detalhe_especial;
                boxEspecial.style.display = 'block';
            } else {
                boxEspecial.style.display = 'none';
            }

            document.getElementById('detalhe-responsavel').textContent = pet.responsavel;
            document.getElementById('detalhe-telefone').textContent = pet.telefone;
            document.getElementById('detalhe-email').textContent = pet.email;

            const btnChat = document.getElementById('detalhe-btn-chat');
            if (meuUsuarioId > 0 && donoOngId !== meuUsuarioId) {
                btnChat.href = `chat.php?animal_id=${pet.id}&contato_id=${donoOngId}`;
                btnChat.textContent = `💬 Conversar no Chat sobre ${pet.nome}`;
                btnChat.style.display = 'inline-flex';
            } else {
                btnChat.style.display = 'none';
            }

            const mainPhoto = document.getElementById('detalhe-foto-principal');
            const thumbsContainer = document.getElementById('detalhe-thumbs');
            const linkNovaAba = document.getElementById('detalhe-abrir-aba');

            thumbsContainer.innerHTML = '';
            const fotos = pet.fotos && pet.fotos.length ? pet.fotos : ['fotos/bolt.jpg'];

            function selecionarFoto(url, thumbEl) {
                mainPhoto.src = url;
                linkNovaAba.href = url;
                document.querySelectorAll('#detalhe-thumbs img').forEach(t => t.classList.remove('active'));
                if (thumbEl) thumbEl.classList.add('active');
            }

            selecionarFoto(fotos[0], null);

            if (fotos.length > 1) {
                fotos.forEach((fotoUrl, index) => {
                    const thumb = document.createElement('img');
                    thumb.src = fotoUrl;
                    if (index === 0) thumb.classList.add('active');
                    thumb.onclick = () => selecionarFoto(fotoUrl, thumb);
                    thumbsContainer.appendChild(thumb);
                });
            }

            document.getElementById('modalDetalhesPet').style.display = 'flex';
        }

        function fecharDetalhesPet() { document.getElementById('modalDetalhesPet').style.display = 'none'; }

        window.onclick = function(event) {
            if (event.target === document.getElementById('modalDetalhesPet')) fecharDetalhesPet();
        };
    </script>
</body>
</html>