<?php
session_start();
require_once 'banco/conexao.php';

$usuario_id = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
if ($usuario_id <= 0) {
    echo "<script>alert('Faça login para acessar o chat de adoção.'); window.location.href = 'index.php';</script>";
    exit;
}

$animal_ativo  = isset($_GET['animal_id']) ? (int)$_GET['animal_id'] : 0;
$contato_ativo = isset($_GET['contato_id']) ? (int)$_GET['contato_id'] : 0;

function primeiraFoto($raw) {
    if (empty($raw)) return 'fotos/bolt.jpg';
    if (strpos($raw, '|') !== false) return explode('|', $raw)[0];
    return $raw;
}

// Carrega todas as conversas existentes do usuário
$sqlConversas = "
    SELECT 
        m.animal_id,
        CASE WHEN m.remetente_id = :eu1 THEN m.destinatario_id ELSE m.remetente_id END AS contato_id,
        a.nome AS animal_nome,
        a.foto_url AS animal_foto,
        a.status AS animal_status,
        u.nome AS contato_nome,
        u.tipo AS contato_tipo,
        MAX(m.id) AS ultima_msg_id,
        SUM(CASE WHEN m.destinatario_id = :eu2 AND m.lida = 0 THEN 1 ELSE 0 END) AS nao_lidas
    FROM mensagens m
    INNER JOIN animais a ON a.id = m.animal_id
    INNER JOIN usuarios u ON u.id = (CASE WHEN m.remetente_id = :eu3 THEN m.destinatario_id ELSE m.remetente_id END)
    WHERE m.remetente_id = :eu4 OR m.destinatario_id = :eu5
    GROUP BY m.animal_id, contato_id, a.nome, a.foto_url, a.status, u.nome, u.tipo
    ORDER BY ultima_msg_id DESC
";
$stmtConv = $pdo->prepare($sqlConversas);
$stmtConv->execute([
    ':eu1' => $usuario_id,
    ':eu2' => $usuario_id,
    ':eu3' => $usuario_id,
    ':eu4' => $usuario_id,
    ':eu5' => $usuario_id
]);
$conversas = $stmtConv->fetchAll();

// Se o usuário clicou em "Conversar" na ficha de um animal mas ainda não enviou a 1ª mensagem
$info_nova_conversa = null;
if ($animal_ativo > 0 && $contato_ativo > 0 && $contato_ativo !== $usuario_id) {
    $ja_existe = false;
    foreach ($conversas as $c) {
        if ((int)$c['animal_id'] === $animal_ativo && (int)$c['contato_id'] === $contato_ativo) {
            $ja_existe = true;
            $info_nova_conversa = $c;
            break;
        }
    }

    if (!$ja_existe) {
        $stmtA = $pdo->prepare("SELECT id, nome, foto_url, status FROM animais WHERE id = :id LIMIT 1");
        $stmtA->execute([':id' => $animal_ativo]);
        $petInfo = $stmtA->fetch();

        $stmtU = $pdo->prepare("SELECT id, nome, tipo FROM usuarios WHERE id = :id LIMIT 1");
        $stmtU->execute([':id' => $contato_ativo]);
        $userInfo = $stmtU->fetch();

        if ($petInfo && $userInfo) {
            $info_nova_conversa = [
                'animal_id'     => $petInfo['id'],
                'contato_id'    => $userInfo['id'],
                'animal_nome'   => $petInfo['nome'],
                'animal_foto'   => $petInfo['foto_url'],
                'animal_status' => $petInfo['status'],
                'contato_nome'  => $userInfo['nome'],
                'contato_tipo'  => $userInfo['tipo'],
                'nao_lidas'     => 0
            ];
            array_unshift($conversas, $info_nova_conversa);
        }
    }
} elseif (!empty($conversas) && ($animal_ativo === 0 || $contato_ativo === 0)) {
    // Abre automaticamente a conversa mais recente se houver
    $animal_ativo  = (int)$conversas[0]['animal_id'];
    $contato_ativo = (int)$conversas[0]['contato_id'];
    $info_nova_conversa = $conversas[0];
} else {
    foreach ($conversas as $c) {
        if ((int)$c['animal_id'] === $animal_ativo && (int)$c['contato_id'] === $contato_ativo) {
            $info_nova_conversa = $c;
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mensagens & Adoção - Patas Conectadas</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .chat-wrapper {
            max-width: 1120px;
            width: 95%;
            margin: 24px auto;
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 20px;
            box-shadow: var(--shadow);
            display: grid;
            grid-template-columns: 330px 1fr;
            height: 76vh;
            min-height: 500px;
            overflow: hidden;
        }

        /* Lista lateral de conversas */
        .chat-sidebar {
            border-right: 1px solid var(--border-color);
            display: flex;
            flex-direction: column;
            background: #FDFBF7;
        }

        .chat-sidebar-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border-color);
            font-weight: 800;
            font-size: 18px;
            color: var(--primary);
        }

        .chat-list {
            overflow-y: auto;
            flex: 1;
        }

        .chat-item {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 14px 18px;
            text-decoration: none;
            color: var(--text-main);
            border-bottom: 1px solid var(--border-color);
            transition: background 0.15s;
        }

        .chat-item:hover {
            background: #F3EFE6;
        }

        .chat-item.active {
            background: #E8F5E9;
            border-left: 4px solid var(--primary);
        }

        .chat-item-img {
            width: 48px;
            height: 48px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid var(--border-color);
            flex-shrink: 0;
        }

        .chat-item-info {
            flex: 1;
            min-width: 0;
        }

        .chat-item-title {
            font-weight: 800;
            font-size: 14px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .chat-item-sub {
            font-size: 12px;
            color: var(--text-muted);
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .badge-unread {
            background: var(--accent);
            color: #fff;
            font-size: 11px;
            font-weight: 800;
            padding: 2px 8px;
            border-radius: 20px;
        }

        /* Área principal da conversa */
        .chat-main {
            display: flex;
            flex-direction: column;
            height: 100%;
            background: #FFFFFF;
        }

        .chat-main-header {
            padding: 14px 22px;
            border-bottom: 1px solid var(--border-color);
            display: flex;
            align-items: center;
            gap: 14px;
            background: var(--bg-card);
        }

        .chat-messages {
            flex: 1;
            padding: 20px;
            overflow-y: auto;
            display: flex;
            flex-direction: column;
            gap: 10px;
            background-color: #FAF7F2;
        }

        .msg-bubble {
            max-width: 72%;
            padding: 10px 15px;
            border-radius: 16px;
            font-size: 14px;
            line-height: 1.45;
            word-wrap: break-word;
            position: relative;
        }

        .msg-sent {
            align-self: flex-end;
            background-color: var(--primary);
            color: #FFFFFF;
            border-bottom-right-radius: 4px;
        }

        .msg-received {
            align-self: flex-start;
            background-color: #FFFFFF;
            color: var(--text-main);
            border: 1px solid var(--border-color);
            border-bottom-left-radius: 4px;
        }

        .msg-time {
            display: block;
            font-size: 10px;
            margin-top: 4px;
            opacity: 0.75;
            text-align: right;
        }

        .chat-input-bar {
            padding: 14px 18px;
            border-top: 1px solid var(--border-color);
            display: flex;
            gap: 10px;
            background: #FFFFFF;
        }

        .chat-input-bar input {
            flex: 1;
            border-radius: 25px;
            padding: 12px 18px;
        }

        .chat-input-bar button {
            border-radius: 25px;
            padding: 0 24px;
        }

        .empty-chat {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            color: var(--text-muted);
            padding: 30px;
            text-align: center;
        }

        @media (max-width: 760px) {
            .chat-wrapper {
                grid-template-columns: 1fr;
                height: auto;
            }
            .chat-sidebar {
                max-height: 240px;
                border-right: none;
                border-bottom: 1px solid var(--border-color);
            }
            .chat-main {
                height: 60vh;
            }
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="index.php" class="btn btn-outline">← Início</a>
            <?php include 'includes/header_usuario.php'; ?>
        </div>
    </header>

    <div class="chat-wrapper">
        <!-- Lista de Conversas -->
        <div class="chat-sidebar">
            <div class="chat-sidebar-header">💬 Conversas de Adoção</div>
            <div class="chat-list">
                <?php if (!empty($conversas)): ?>
                    <?php foreach ($conversas as $conv): ?>
                        <?php $ativa = ((int)$conv['animal_id'] === $animal_ativo && (int)$conv['contato_id'] === $contato_ativo); ?>
                        <a href="chat.php?animal_id=<?= $conv['animal_id'] ?>&contato_id=<?= $conv['contato_id'] ?>" class="chat-item <?= $ativa ? 'active' : '' ?>">
                            <img src="<?= htmlspecialchars(primeiraFoto($conv['animal_foto'])) ?>" alt="Pet" class="chat-item-img">
                            <div class="chat-item-info">
                                <div class="chat-item-title">🐾 <?= htmlspecialchars($conv['animal_nome']) ?></div>
                                <div class="chat-item-sub">Com: <?= htmlspecialchars($conv['contato_nome']) ?></div>
                            </div>
                            <?php if ((int)$conv['nao_lidas'] > 0 && !$ativa): ?>
                                <span class="badge-unread"><?= (int)$conv['nao_lidas'] ?></span>
                            <?php endif; ?>
                        </a>
                    <?php endforeach; ?>
                <?php else: ?>
                    <div style="padding: 25px; text-align: center; color: var(--text-muted); font-size: 13px;">
                        Você ainda não iniciou nenhuma conversa.<br><br>
                        Abra a ficha de um pet na página inicial e clique em <strong>"Conversar sobre Adoção"</strong>!
                    </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- Janela do Chat -->
        <div class="chat-main">
            <?php if ($info_nova_conversa): ?>
                <div class="chat-main-header">
                    <img src="<?= htmlspecialchars(primeiraFoto($info_nova_conversa['animal_foto'])) ?>" alt="Pet" class="chat-item-img">
                    <div>
                        <div style="font-weight: 800; font-size: 16px; color: var(--primary);">
                            Interesse em: <?= htmlspecialchars($info_nova_conversa['animal_nome']) ?>
                        </div>
                        <div style="font-size: 13px; color: var(--text-muted);">
                            Conversando com <strong><?= htmlspecialchars($info_nova_conversa['contato_nome']) ?></strong>
                            <?= $info_nova_conversa['contato_tipo'] === 'ong' ? '(ONG)' : '' ?>
                        </div>
                    </div>
                </div>

                <div id="chatMessages" class="chat-messages">
                    <div style="text-align: center; color: var(--text-muted); font-size: 13px; margin: auto;">
                        Carregando mensagens...
                    </div>
                </div>

                <form id="formChat" class="chat-input-bar" onsubmit="enviarMensagem(event)">
                    <input type="text" id="inputMensagem" placeholder="Escreva sua mensagem sobre a adoção..." autocomplete="off" required>
                    <button type="submit" class="btn btn-primary">Enviar ➤</button>
                </form>
            <?php else: ?>
                <div class="empty-chat">
                    <div style="font-size: 48px; margin-bottom: 10px;">🐾💬</div>
                    <h3 style="color: var(--text-main); margin-bottom: 6px;">Nenhuma conversa selecionada</h3>
                    <p style="font-size: 14px; max-width: 360px;">
                        Escolha um animal na vitrine e clique em <strong>"Conversar sobre Adoção"</strong> para tirar dúvidas e combinar a adoção com o responsável.
                    </p>
                </div>
            <?php endif; ?>
        </div>
    </div>

    <footer>
        <p><strong>🐾 Patas Conectadas</strong> — Plataforma de Adoção Responsável e Apoio às ONGs</p>
    </footer>

    <?php if ($info_nova_conversa): ?>
    <script>
        const animalId  = <?= (int)$info_nova_conversa['animal_id'] ?>;
        const contatoId = <?= (int)$info_nova_conversa['contato_id'] ?>;
        let ultimoTotal = -1;

        function escaparHtml(texto) {
            const div = document.createElement('div');
            div.textContent = texto;
            return div.innerHTML;
        }

        async function carregarMensagens() {
            try {
                const resp = await fetch(`api_chat.php?acao=listar&animal_id=${animalId}&contato_id=${contatoId}`);
                const dados = await resp.json();
                if (!dados.sucesso) return;

                const box = document.getElementById('chatMessages');
                if (dados.mensagens.length === 0) {
                    box.innerHTML = `<div style="text-align:center; color:var(--text-muted); font-size:13px; margin:auto;">
                        Nenhuma mensagem ainda. Envie um "Olá!" para iniciar a conversa sobre <strong><?= htmlspecialchars($info_nova_conversa['animal_nome']) ?></strong>! 🐾
                    </div>`;
                    ultimoTotal = 0;
                    return;
                }

                if (dados.mensagens.length !== ultimoTotal) {
                    box.innerHTML = dados.mensagens.map(m => {
                        const souEu = parseInt(m.remetente_id) === parseInt(dados.meu_id);
                        return `
                            <div class="msg-bubble ${souEu ? 'msg-sent' : 'msg-received'}">
                                ${escaparHtml(m.mensagem).replace(/\n/g, '<br>')}
                                <span class="msg-time">${m.hora}</span>
                            </div>
                        `;
                    }).join('');
                    box.scrollTop = box.scrollHeight;
                    ultimoTotal = dados.mensagens.length;
                }
            } catch (e) {
                console.error(e);
            }
        }

        async function enviarMensagem(event) {
            event.preventDefault();
            const input = document.getElementById('inputMensagem');
            const texto = input.value.trim();
            if (!texto) return;

            input.value = '';

            const formData = new FormData();
            formData.append('acao', 'enviar');
            formData.append('animal_id', animalId);
            formData.append('destinatario_id', contatoId);
            formData.append('mensagem', texto);

            try {
                const resp = await fetch('api_chat.php', { method: 'POST', body: formData });
                const res = await resp.json();
                if (res.sucesso) {
                    carregarMensagens();
                } else {
                    alert(res.mensagem || 'Erro ao enviar mensagem.');
                }
            } catch (e) {
                alert('Falha de conexão ao enviar mensagem.');
            }
        }

        carregarMensagens();
        setInterval(carregarMensagens, 3000);
    </script>
    <?php endif; ?>
</body>
</html>