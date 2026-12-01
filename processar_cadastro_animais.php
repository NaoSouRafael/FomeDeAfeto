<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

session_start();
require_once 'banco/conexao.php';

echo "<pre>";
echo "=== 1. DADOS RECEBIDOS (POST) ===\n";
print_r($_POST);

echo "\n=== 2. ARQUIVOS RECEBIDOS (FILES) ===\n";
print_r($_FILES);

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("\nERRO: Não veio via POST.");
}

// Verifica colunas da tabela animais
echo "\n=== 3. COLUNAS DA TABELA ANIMAIS ===\n";
$cols = $pdo->query("SHOW COLUMNS FROM animais")->fetchAll(PDO::FETCH_COLUMN);
print_r($cols);

// Tenta fazer o upload simples
$caminhos_salvos = [];
if (isset($_FILES['fotos']) && !empty($_FILES['fotos']['name'][0])) {
    $dir = 'uploads/animais/';
    if (!is_dir($dir)) mkdir($dir, 0755, true);

    foreach ($_FILES['fotos']['tmp_name'] as $i => $tmp) {
        if ($_FILES['fotos']['error'][$i] === UPLOAD_ERR_OK) {
            $ext = strtolower(pathinfo($_FILES['fotos']['name'][$i], PATHINFO_EXTENSION));
            $dest = $dir . uniqid('pet_', true) . '.' . $ext;
            if (move_uploaded_file($tmp, $dest)) {
                $caminhos_salvos[] = $dest;
            }
        } else {
            echo "\nERRO NO UPLOAD DA FOTO $i: Código " . $_FILES['fotos']['error'][$i] . "\n";
        }
    }
}

$foto_url = implode(',', $caminhos_salvos);

// Tenta inserir no banco mostrando qualquer erro SQL
echo "\n=== 4. TENTANDO GRAVAR NO BANCO ===\n";
try {
    $sql = "INSERT INTO animais (
                nome, especie, raca, porte, sexo, idade_aproximada, cor,
                castrado, vacinado, desvermifugado, necessidades_especiais,
                detalhe_especial, descricao, foto_url
            ) VALUES (
                :nome, :especie, :raca, :porte, :sexo, :idade_aproximada, :cor,
                :castrado, :vacinado, :desvermifugado, :necessidades_especiais,
                :detalhe_especial, :descricao, :foto_url
            )";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':nome'                   => trim($_POST['nome_pet'] ?? 'Teste'),
        ':especie'                => $_POST['especie'] ?? 'cachorro',
        ':raca'                   => trim($_POST['raca'] ?? 'SRD'),
        ':porte'                  => $_POST['porte'] ?? 'medio',
        ':sexo'                   => $_POST['sexo'] ?? 'macho',
        ':idade_aproximada'       => $_POST['idade_aproximada'] ?? 'adulto',
        ':cor'                    => trim($_POST['cor'] ?? 'Caramelo'),
        ':castrado'               => isset($_POST['castrado']) ? 1 : 0,
        ':vacinado'               => isset($_POST['vacinado']) ? 1 : 0,
        ':desvermifugado'         => isset($_POST['desvermifugado']) ? 1 : 0,
        ':necessidades_especiais' => isset($_POST['necessidades_especiais']) ? 1 : 0,
        ':detalhe_especial'       => !empty($_POST['detalhe_especial']) ? trim($_POST['detalhe_especial']) : null,
        ':descricao'              => trim($_POST['descricao'] ?? ''),
        ':foto_url'               => $foto_url
    ]);

    echo "SUCESSO! ID inserido no banco: " . $pdo->lastInsertId() . "\n";
} catch (PDOException $e) {
    echo "FALHA NO SQL: " . $e->getMessage() . "\n";
}
echo "</pre>";