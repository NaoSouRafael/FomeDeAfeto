<?php
$nao_lidas_total = 0;
$relatos_pendentes = 0;

if (!empty($_SESSION['usuario_id']) && isset($pdo)) {
    if (!isset($_SESSION['usuario_foto'])) {
        $stmtFoto = $pdo->prepare("SELECT foto_url FROM usuarios WHERE id = :id LIMIT 1");
        $stmtFoto->execute([':id' => $_SESSION['usuario_id']]);
        $rowFoto = $stmtFoto->fetch();
        $_SESSION['usuario_foto'] = $rowFoto['foto_url'] ?? '';
    }

    try {
        $stmtMsg = $pdo->prepare("SELECT COUNT(*) FROM mensagens WHERE destinatario_id = :id AND lida = 0");
        $stmtMsg->execute([':id' => $_SESSION['usuario_id']]);
        $nao_lidas_total = (int)$stmtMsg->fetchColumn();
    } catch (PDOException $e) {
        $nao_lidas_total = 0;
    }

    if (($_SESSION['usuario_tipo'] ?? '') === 'adm') {
        try {
            $stmtRel = $pdo->query("SELECT COUNT(*) FROM relatos WHERE status = 'pendente'");
            $relatos_pendentes = (int)$stmtRel->fetchColumn();
        } catch (PDOException $e) {
            $relatos_pendentes = 0;
        }
    }
}

$nome_sessao = $_SESSION['usuario_nome'] ?? 'Usuário';
$tipo_sessao = $_SESSION['usuario_tipo'] ?? 'comum';
$foto_sessao = $_SESSION['usuario_foto'] ?? '';
?>

<!-- Ícone de Notificação de Mensagens -->
<a href="chat.php" class="btn btn-outline" id="btnNotificacaoChat" title="Mensagens e Notificações de Adoção" style="position: relative; padding: 9px 13px;">
    🔔
    <span id="badgeNotificacao" style="<?= $nao_lidas_total > 0 ? 'display: inline-block;' : 'display: none;' ?> position: absolute; top: -6px; right: -6px; background: #F4511E; color: #FFFFFF; font-size: 11px; font-weight: 800; min-width: 20px; height: 20px; line-height: 20px; text-align: center; border-radius: 50%; padding: 0 5px; box-shadow: 0 2px 6px rgba(0,0,0,0.2);">
        <?= $nao_lidas_total ?>
    </span>
</a>

<!-- Aba / Botão de Conversas -->
<a href="chat.php" class="btn btn-outline">💬 Conversas</a>

<?php if ($tipo_sessao === 'adm'): ?>
    <a href="admin.php" class="btn btn-primary" style="background-color: #c2185b; border-color: #c2185b; position: relative;">
        ⚙️ Painel ADM
        <?php if ($relatos_pendentes > 0): ?>
            <span title="<?= $relatos_pendentes ?> relato(s) pendente(s)" style="background: #ffeb3b; color: #b71c1c; font-size: 11px; font-weight: 900; padding: 1px 7px; border-radius: 12px; margin-left: 5px;">
                🚨 <?= $relatos_pendentes ?>
            </span>
        <?php endif; ?>
    </a>
<?php endif; ?>

<div class="user-menu-wrapper">
    <button type="button" class="user-avatar-btn" onclick="toggleUserDropdown(event)" title="Conta de <?= htmlspecialchars($nome_sessao) ?>">
        <?php if (!empty($foto_sessao)): ?>
            <img src="<?= htmlspecialchars($foto_sessao) ?>" alt="Foto de perfil">
        <?php else: ?>
            <svg viewBox="0 0 24 24" width="26" height="26" fill="currentColor" aria-hidden="true">
                <path d="M12 12c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm0 2c-3.33 0-10 1.67-10 5v3h20v-3c0-3.33-6.67-5-10-5z"/>
            </svg>
        <?php endif; ?>
    </button>

    <div id="userDropdown" class="user-dropdown">
        <div class="user-dropdown-header">
            <strong><?= htmlspecialchars(explode(' ', $nome_sessao)[0]) ?></strong>
            <span><?= $tipo_sessao === 'ong' ? 'Conta ONG' : ($tipo_sessao === 'adm' ? 'Administrador' : 'Adotante / Protetor') ?></span>
        </div>
        <a href="chat.php">💬 Minhas Conversas</a>
        <a href="configuracoes.php">⚙️ Configurações</a>
        <a href="logout.php" class="dropdown-logout">🚪 Sair</a>
    </div>
</div>

<script>
    function toggleUserDropdown(event) {
        event.stopPropagation();
        document.getElementById('userDropdown').classList.toggle('open');
    }

    document.addEventListener('click', function(event) {
        const dropdown = document.getElementById('userDropdown');
        const wrapper = document.querySelector('.user-menu-wrapper');
        if (dropdown && wrapper && !wrapper.contains(event.target)) {
            dropdown.classList.remove('open');
        }
    });

    setInterval(async function() {
        try {
            const resp = await fetch('api_chat.php?acao=notificacoes');
            const dados = await resp.json();
            const badge = document.getElementById('badgeNotificacao');
            if (dados.sucesso && badge) {
                if (dados.nao_lidas > 0) {
                    badge.textContent = dados.nao_lidas;
                    badge.style.display = 'inline-block';
                } else {
                    badge.style.display = 'none';
                }
            }
        } catch (e) {}
    }, 5000);
</script>