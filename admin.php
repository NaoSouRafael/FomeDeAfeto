<?php
session_start();
require_once 'banco/conexao.php';

// Bloqueia acesso de quem não está logado ou não é ADM
if (!isset($_SESSION['usuario_id']) || ($_SESSION['usuario_tipo'] ?? '') !== 'adm') {
    echo "<script>
            alert('Acesso restrito! Apenas administradores podem acessar esta área.');
            window.location.href = 'index.php';
          </script>";
    exit;
}

// Ações de moderação (Excluir Animal, Atualizar Status, Excluir Usuário)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $acao = $_POST['acao'] ?? '';

    if ($acao === 'excluir_animal' && !empty($_POST['animal_id'])) {
        $stmt = $pdo->prepare("DELETE FROM animais WHERE id = :id");
        $stmt->execute([':id' => (int)$_POST['animal_id']]);
        $msg = "Animal removido da plataforma.";
    } elseif ($acao === 'status_animal' && !empty($_POST['animal_id']) && !empty($_POST['novo_status'])) {
        $status_validos = ['disponivel', 'adotado', 'em_processo'];
        if (in_array($_POST['novo_status'], $status_validos)) {
            $stmt = $pdo->prepare("UPDATE animais SET status = :status WHERE id = :id");
            $stmt->execute([
                ':status' => $_POST['novo_status'],
                ':id'     => (int)$_POST['animal_id']
            ]);
            $msg = "Status do animal atualizado!";
        }
    } elseif ($acao === 'excluir_usuario' && !empty($_POST['usuario_id'])) {
        $id_alvo = (int)$_POST['usuario_id'];
        if ($id_alvo !== (int)$_SESSION['usuario_id']) {
            $stmt = $pdo->prepare("DELETE FROM usuarios WHERE id = :id");
            $stmt->execute([':id' => $id_alvo]);
            $msg = "Usuário/ONG removido com sucesso.";
        } else {
            $msg = "Você não pode excluir sua própria conta de administrador por aqui.";
        }
    }

    if (!empty($msg)) {
        echo "<script>alert('$msg'); window.location.href = 'admin.php';</script>";
        exit;
    }
}

// Busca dados para o painel
$animais  = $pdo->query("SELECT a.*, u.nome AS responsavel FROM animais a LEFT JOIN usuarios u ON a.cadastrado_por = u.id ORDER BY a.criado_em DESC")->fetchAll();
$usuarios = $pdo->query("SELECT id, nome, email, telefone, tipo, cnpj, criado_em FROM usuarios ORDER BY criado_em DESC")->fetchAll();

$total_disponiveis = count(array_filter($animais, fn($a) => $a['status'] === 'disponivel'));
$total_adotados    = count(array_filter($animais, fn($a) => $a['status'] === 'adotado'));
$total_ongs        = count(array_filter($usuarios, fn($u) => $u['tipo'] === 'ong'));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Patas Conectadas</title>
    <link rel="icon" type="image/png" href="fotos/logoSite.png">
    <link rel="stylesheet" href="css/global.css">
    <style>
        .admin-container { max-width: 1150px; margin: 35px auto; padding: 0 20px; }
        .stats-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 18px; margin-bottom: 35px;
        }
        .stat-card {
            background: var(--bg-card, #fff); padding: 20px; border-radius: var(--radius, 8px);
            border: 1px solid var(--border-color, #e0e0e0); box-shadow: var(--shadow);
            text-align: center;
        }
        .stat-number { font-size: 28px; font-weight: 700; color: var(--primary, #2e7d32); }
        .stat-label { font-size: 13px; color: var(--text-muted, #666); margin-top: 4px; }

        .admin-section {
            background: var(--bg-card, #fff); padding: 24px; border-radius: var(--radius, 8px);
            border: 1px solid var(--border-color, #e0e0e0); box-shadow: var(--shadow);
            margin-bottom: 35px; overflow-x: auto;
        }
        .admin-section h2 { margin-bottom: 18px; font-size: 20px; color: var(--text-main); }

        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px 10px; text-align: left; border-bottom: 1px solid #eee; }
        th { background-color: #f8f9fa; font-weight: 600; color: #333; }

        .badge {
            padding: 3px 10px; border-radius: 20px; font-size: 12px; font-weight: 600;
            text-transform: uppercase;
        }
        .badge-disponivel { background: #e8f5e9; color: #2e7d32; }
        .badge-adotado { background: #e3f2fd; color: #1565c0; }
        .badge-em_processo { background: #fff3e0; color: #ef6c00; }
        .badge-adm { background: #fce4ec; color: #c2185b; }
        .badge-ong { background: #e8f5e9; color: #2e7d32; }
        .badge-comum { background: #f1f3f5; color: #495057; }

        .btn-danger {
            background-color: #d32f2f; color: #fff; border: none; padding: 6px 12px;
            border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600;
        }
        .btn-danger:hover { background-color: #b71c1c; }

        .select-status { padding: 5px 8px; border-radius: 6px; border: 1px solid #ccc; font-size: 12px; }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas — ADM</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="index.php" class="btn btn-outline">Ver Site</a>
            <a href="cadastroAnimais.html" class="btn btn-primary">+ Cadastrar Pet</a>
            <a href="logout.php" class="btn btn-outline" style="color: #d32f2f; border-color: #d32f2f;">Sair</a>
        </div>
    </header>

    <div class="admin-container">
        <h1 style="margin-bottom: 25px; font-size: 26px;">Painel de Gestão da Plataforma</h1>

        <!-- Resumo Numérico -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-number"><?= $total_disponiveis ?></div>
                <div class="stat-label">Pets Disponíveis</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_adotados ?></div>
                <div class="stat-label">Pets Adotados</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= $total_ongs ?></div>
                <div class="stat-label">ONGs Parceiras</div>
            </div>
            <div class="stat-card">
                <div class="stat-number"><?= count($usuarios) ?></div>
                <div class="stat-label">Total de Contas</div>
            </div>
        </div>

        <!-- Gerenciamento de Animais -->
        <div class="admin-section">
            <h2>Gerenciar Animais Cadastrados</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Espécie / Porte</th>
                        <th>Responsável</th>
                        <th>Status</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($animais as $pet): ?>
                        <tr>
                            <td>#<?= $pet['id'] ?></td>
                            <td><strong><?= htmlspecialchars($pet['nome']) ?></strong></td>
                            <td><?= htmlspecialchars($pet['especie']) ?> (<?= htmlspecialchars($pet['porte']) ?>)</td>
                            <td><?= htmlspecialchars($pet['responsavel'] ?? 'Não vinculado') ?></td>
                            <td>
                                <form method="POST" style="display: inline;">
                                    <input type="hidden" name="acao" value="status_animal">
                                    <input type="hidden" name="animal_id" value="<?= $pet['id'] ?>">
                                    <select name="novo_status" class="select-status" onchange="this.form.submit()">
                                        <option value="disponivel" <?= $pet['status'] === 'disponivel' ? 'selected' : '' ?>>Disponível</option>
                                        <option value="em_processo" <?= $pet['status'] === 'em_processo' ? 'selected' : '' ?>>Em Processo</option>
                                        <option value="adotado" <?= $pet['status'] === 'adotado' ? 'selected' : '' ?>>Adotado</option>
                                    </select>
                                </form>
                            </td>
                            <td>
                                <form method="POST" onsubmit="return confirm('Tem certeza que deseja excluir este animal?');" style="display: inline;">
                                    <input type="hidden" name="acao" value="excluir_animal">
                                    <input type="hidden" name="animal_id" value="<?= $pet['id'] ?>">
                                    <button type="submit" class="btn-danger">Excluir</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($animais)): ?>
                        <tr><td colspan="6" style="text-align: center; color: #777;">Nenhum animal cadastrado ainda.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Gerenciamento de Usuários e ONGs -->
        <div class="admin-section">
            <h2>Gerenciar Usuários, ONGs e Administradores</h2>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Tipo</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td>#<?= $u['id'] ?></td>
                            <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= htmlspecialchars($u['telefone'] ?? '-') ?></td>
                            <td><span class="badge badge-<?= htmlspecialchars($u['tipo']) ?>"><?= htmlspecialchars($u['tipo']) ?></span></td>
                            <td>
                                <?php if ((int)$u['id'] !== (int)$_SESSION['usuario_id']): ?>
                                    <form method="POST" onsubmit="return confirm('Excluir esta conta permanentemente?');" style="display: inline;">
                                        <input type="hidden" name="acao" value="excluir_usuario">
                                        <input type="hidden" name="usuario_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn-danger">Excluir Conta</button>
                                    </form>
                                <?php else: ?>
                                    <small style="color: #888;">(Você)</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

</body>
</html>