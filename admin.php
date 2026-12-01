<?php
session_start();
require_once 'banco/conexao.php';

$usuario_id   = isset($_SESSION['usuario_id']) ? (int)$_SESSION['usuario_id'] : 0;
$usuario_tipo = $_SESSION['usuario_tipo'] ?? '';

if ($usuario_id <= 0 || $usuario_tipo !== 'adm') {
    echo "<script>alert('Acesso restrito aos administradores.'); window.location.href = 'index.php';</script>";
    exit;
}

// Ações nos relatos de problemas
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['acao_relato'], $_POST['relato_id'])) {
    $relato_id = (int)$_POST['relato_id'];
    if ($_POST['acao_relato'] === 'resolver') {
        $pdo->prepare("UPDATE relatos SET status = 'resolvido' WHERE id = :id")->execute([':id' => $relato_id]);
    } elseif ($_POST['acao_relato'] === 'excluir') {
        $pdo->prepare("DELETE FROM relatos WHERE id = :id")->execute([':id' => $relato_id]);
    }
    header('Location: admin.php');
    exit;
}

// Ação para excluir usuário
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['excluir_usuario_id'])) {
    $alvo_id = (int)$_POST['excluir_usuario_id'];
    if ($alvo_id > 0 && $alvo_id !== $usuario_id) {
        $pdo->prepare("DELETE FROM usuarios WHERE id = :id")->execute([':id' => $alvo_id]);
    }
    header('Location: admin.php');
    exit;
}

$relatos = [];
try {
    $relatos = $pdo->query("SELECT * FROM relatos ORDER BY FIELD(status, 'pendente', 'resolvido'), criado_em DESC")->fetchAll();
} catch (PDOException $e) {
    $relatos = [];
}

$usuarios = $pdo->query("SELECT id, nome, email, telefone, tipo FROM usuarios ORDER BY id DESC")->fetchAll();
$animais  = $pdo->query("SELECT a.id, a.nome, a.especie, a.porte, a.status, u.nome AS dono FROM animais a LEFT JOIN usuarios u ON a.cadastrado_por = u.id ORDER BY a.id DESC")->fetchAll();

$total_pendentes = count(array_filter($relatos, fn($r) => $r['status'] === 'pendente'));
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Painel Administrativo - Patas Conectadas</title>
    <link rel="stylesheet" href="css/global.css">
    <style>
        .admin-container { max-width: 1120px; width: 94%; margin: 32px auto; }
        .stats-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(210px, 1fr));
            gap: 16px;
            margin-bottom: 30px;
        }
        .stat-card {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 20px;
            box-shadow: var(--shadow);
        }
        .stat-card strong { display: block; font-size: 28px; color: var(--primary); margin-top: 4px; }
        .admin-table-wrapper {
            background: var(--bg-card);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            overflow-x: auto;
            box-shadow: var(--shadow);
            margin-bottom: 35px;
        }
        table { width: 100%; border-collapse: collapse; font-size: 14px; }
        th, td { padding: 12px 16px; text-align: left; border-bottom: 1px solid var(--border-color); }
        th { background: var(--bg-body); font-weight: 800; color: var(--text-main); }
        .badge-status {
            font-size: 11px; font-weight: 800; padding: 3px 10px;
            border-radius: 20px; text-transform: uppercase;
        }
    </style>
</head>
<body>

    <header>
        <a href="index.php" class="logo">🐾 Patas Conectadas</a>
        <div style="display: flex; gap: 10px; align-items: center;">
            <a href="index.php" class="btn btn-outline">← Voltar ao Site</a>
            <?php include 'includes/header_usuario.php'; ?>
        </div>
    </header>

    <div class="admin-container">
        <h1 style="font-size: 28px; font-weight: 800; color: #c2185b; margin-bottom: 6px;">⚙️ Painel Administrativo</h1>
        <p style="color: var(--text-muted); margin-bottom: 24px;">Gerencie relatos de problemas, anúncios de animais e contas cadastradas.</p>

        <div class="stats-row">
            <div class="stat-card" style="<?= $total_pendentes > 0 ? 'border-color: #ef5350; background: #fff8f8;' : '' ?>">
                <span>🚨 Relatos Pendentes</span>
                <strong style="color: #d32f2f;"><?= $total_pendentes ?></strong>
            </div>
            <div class="stat-card">
                <span>🐾 Total de Animais</span>
                <strong><?= count($animais) ?></strong>
            </div>
            <div class="stat-card">
                <span>👥 Total de Usuários / ONGs</span>
                <strong><?= count($usuarios) ?></strong>
            </div>
        </div>

        <!-- RELATOS DE PROBLEMAS E DENÚNCIAS -->
        <h2 style="margin-bottom: 14px; color: #c2185b; font-size: 21px;">
            🚨 Relatos de Problemas e Denúncias (<?= $total_pendentes ?> pendentes)
        </h2>

        <?php if (!empty($relatos)): ?>
            <div style="display: flex; flex-direction: column; gap: 12px; margin-bottom: 36px;">
                <?php foreach ($relatos as $rel): ?>
                    <div style="background: var(--bg-card); border: 1.5px solid <?= $rel['status'] === 'pendente' ? '#ef5350' : 'var(--border-color)' ?>; border-radius: 14px; padding: 18px; display: flex; justify-content: space-between; align-items: flex-start; gap: 16px; flex-wrap: wrap; box-shadow: var(--shadow);">
                        <div style="flex: 1; min-width: 250px;">
                            <div style="display: flex; gap: 8px; align-items: center; margin-bottom: 8px; flex-wrap: wrap;">
                                <span class="badge-status" style="background: <?= $rel['status'] === 'pendente' ? '#ffebee' : '#e8f5e9' ?>; color: <?= $rel['status'] === 'pendente' ? '#c62828' : '#2e7d32' ?>;">
                                    <?= $rel['status'] === 'pendente' ? '🚨 Pendente' : '✔ Resolvido' ?>
                                </span>
                                <strong style="font-size: 15px;"><?= htmlspecialchars($rel['tipo_problema']) ?></strong>
                                <span style="font-size: 12px; color: var(--text-muted);">• <?= date('d/m/Y H:i', strtotime($rel['criado_em'])) ?></span>
                            </div>
                            <p style="font-size: 14px; margin-bottom: 8px; white-space: pre-line; line-height: 1.5;"><?= htmlspecialchars($rel['descricao']) ?></p>
                            <small style="color: var(--text-muted);">
                                Enviado por: <strong><?= htmlspecialchars($rel['nome_contato'] ?? 'Visitante') ?></strong> | Página: <code><?= htmlspecialchars($rel['pagina_origem']) ?></code>
                            </small>
                        </div>

                        <div style="display: flex; gap: 8px;">
                            <?php if ($rel['status'] === 'pendente'): ?>
                                <form method="POST" style="margin: 0;">
                                    <input type="hidden" name="relato_id" value="<?= $rel['id'] ?>">
                                    <input type="hidden" name="acao_relato" value="resolver">
                                    <button type="submit" class="btn btn-primary" style="font-size: 12px; padding: 8px 14px;">✔ Marcar Resolvido</button>
                                </form>
                            <?php endif; ?>
                            <form method="POST" style="margin: 0;" onsubmit="return confirm('Excluir este relato permanentemente?');">
                                <input type="hidden" name="relato_id" value="<?= $rel['id'] ?>">
                                <input type="hidden" name="acao_relato" value="excluir">
                                <button type="submit" class="btn btn-outline" style="font-size: 12px; padding: 8px 12px; color: #d32f2f; border-color: #d32f2f;">🗑️</button>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div style="background: var(--bg-card); padding: 22px; border-radius: 14px; border: 1px solid var(--border-color); color: var(--text-muted); margin-bottom: 35px;">
                Nenhum problema relatado até o momento.
            </div>
        <?php endif; ?>

        <!-- ANIMAIS CADASTRADOS -->
        <h2 style="margin-bottom: 14px; color: var(--primary); font-size: 21px;">🐾 Animais Cadastrados</h2>
        <div class="admin-table-wrapper">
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
                    <?php foreach ($animais as $a): ?>
                        <tr>
                            <td>#<?= $a['id'] ?></td>
                            <td><strong><?= htmlspecialchars($a['nome']) ?></strong></td>
                            <td style="text-transform: capitalize;"><?= htmlspecialchars($a['especie']) ?> • <?= htmlspecialchars($a['porte']) ?></td>
                            <td><?= htmlspecialchars($a['dono'] ?? 'Não informado') ?></td>
                            <td>
                                <span class="badge-status" style="background: <?= $a['status'] === 'adotado' ? '#e3f2fd' : '#e8f5e9' ?>; color: <?= $a['status'] === 'adotado' ? '#1565c0' : '#2e7d32' ?>;">
                                    <?= htmlspecialchars($a['status']) ?>
                                </span>
                            </td>
                            <td style="display: flex; gap: 6px;">
                                <a href="editar_animal.php?id=<?= $a['id'] ?>&origem=admin.php" class="btn btn-outline" style="font-size: 12px; padding: 5px 10px;">✏️ Editar</a>
                                <form action="excluir_animal.php" method="POST" style="margin: 0;" onsubmit="return confirm('Excluir este animal?');">
                                    <input type="hidden" name="animal_id" value="<?= $a['id'] ?>">
                                    <input type="hidden" name="origem" value="admin.php">
                                    <button type="submit" class="btn btn-outline" style="font-size: 12px; padding: 5px 10px; color: #d32f2f; border-color: #d32f2f;">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <!-- USUÁRIOS E ONGS -->
        <h2 style="margin-bottom: 14px; color: var(--primary); font-size: 21px;">👥 Usuários e ONGs</h2>
        <div class="admin-table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Telefone</th>
                        <th>Tipo</th>
                        <th>Ação</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($usuarios as $u): ?>
                        <tr>
                            <td>#<?= $u['id'] ?></td>
                            <td><strong><?= htmlspecialchars($u['nome']) ?></strong></td>
                            <td><?= htmlspecialchars($u['email']) ?></td>
                            <td><?= htmlspecialchars($u['telefone'] ?? '-') ?></td>
                            <td style="text-transform: uppercase; font-weight: 700;"><?= htmlspecialchars($u['tipo']) ?></td>
                            <td>
                                <?php if ((int)$u['id'] !== $usuario_id): ?>
                                    <form method="POST" style="margin: 0;" onsubmit="return confirm('Excluir esta conta permanentemente?');">
                                        <input type="hidden" name="excluir_usuario_id" value="<?= $u['id'] ?>">
                                        <button type="submit" class="btn btn-outline" style="font-size: 12px; padding: 5px 10px; color: #d32f2f; border-color: #d32f2f;">Excluir</button>
                                    </form>
                                <?php else: ?>
                                    <span style="font-size: 12px; color: var(--text-muted);">Você</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer>
        <p><strong>🐾 Patas Conectadas</strong> — Painel Administrativo</p>
    </footer>
</body>
</html>