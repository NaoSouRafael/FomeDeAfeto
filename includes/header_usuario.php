<?php
// Garante busca da foto atualizada caso ainda não esteja na sessão
if (!empty($_SESSION['usuario_id']) && !isset($_SESSION['usuario_foto']) && isset($pdo)) {
    $stmtFoto = $pdo->prepare("SELECT foto_url FROM usuarios WHERE id = :id LIMIT 1");
    $stmtFoto->execute([':id' => $_SESSION['usuario_id']]);
    $rowFoto = $stmtFoto->fetch();
    $_SESSION['usuario_foto'] = $rowFoto['foto_url'] ?? '';
}

$nome_sessao = $_SESSION['usuario_nome'] ?? 'Usuário';
$tipo_sessao = $_SESSION['usuario_tipo'] ?? 'comum';
$foto_sessao = $_SESSION['usuario_foto'] ?? '';
?>

<?php if ($tipo_sessao === 'adm'): ?>
    <a href="admin.php" class="btn btn-primary" style="background-color: #c2185b; border-color: #c2185b;">⚙️ Painel ADM</a>
<?php endif; ?>

<div class="user-menu-wrapper">
    <button type="button" class="user-avatar-btn" onclick="toggleUserDropdown(event)" title="Conta de <?= htmlspecialchars($nome_sessao) ?>">
        <?php if (!empty($foto_sessao)): ?>
            <img src="<?= htmlspecialchars($foto_sessao) ?>" alt="Foto de perfil">
        <?php else: ?>
            <!-- Ícone padrão de perfil sem foto -->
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
</script>