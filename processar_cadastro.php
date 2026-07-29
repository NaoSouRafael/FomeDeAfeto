<?php
// Exibir erros em modo de desenvolvimento
ini_set('display_errors', 1);
error_reporting(E_ALL);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 1. Sanitize e Coleta dos Campos Básicos
    $tipo_usuario  = filter_input(INPUT_POST, 'tipo_usuario', FILTER_SANITIZE_SPECIAL_CHARS);
    $nome          = filter_input(INPUT_POST, 'nome', FILTER_SANITIZE_SPECIAL_CHARS);
    $email         = filter_input(INPUT_POST, 'email', FILTER_VALIDATE_EMAIL);
    $senha         = $_POST['senha'];
    $telefone      = filter_input(INPUT_POST, 'telefone', FILTER_SANITIZE_SPECIAL_CHARS);
    $redes_sociais = filter_input(INPUT_POST, 'redes_sociais', FILTER_VALIDATE_URL);

    // Criptografia da Senha
    $senha_hash    = password_hash($senha, PASSWORD_DEFAULT);

    if (!$email) {
        die("E-mail inválido. Por favor, volte e corrija.");
    }

    // 2. Dados Condicionais
    $cnpj      = filter_input(INPUT_POST, 'cnpj', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;
    $chave_pix = filter_input(INPUT_POST, 'chave_pix', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;

    $pref_especie = filter_input(INPUT_POST, 'pref_especie', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;
    $pref_porte   = filter_input(INPUT_POST, 'pref_porte', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;
    $pref_raca    = filter_input(INPUT_POST, 'pref_raca', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;
    $pref_cor     = filter_input(INPUT_POST, 'pref_cor', FILTER_SANITIZE_SPECIAL_CHARS) ?? null;

    // 3. Processamento de Upload da Foto
    $caminho_foto = null;

    if (isset($_FILES['foto']) && $_FILES['foto']['error'] === UPLOAD_ERR_OK) {
        $diretorio_destino = 'uploads/';

        // Cria o diretório caso não exista
        if (!is_dir($diretorio_destino)) {
            mkdir($diretorio_destino, 0755, true);
        }

        $extensao = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $extensoes_permitidas = ['jpg', 'jpeg', 'png'];

        if (in_array($extensao, $extensoes_permitidas)) {
            // Gera um nome único para a imagem
            $novo_nome_foto = uniqid('perfil_', true) . '.' . $extensao;
            $caminho_foto = $diretorio_destino . $novo_nome_foto;

            if (!move_uploaded_file($_FILES['foto']['tmp_name'], $caminho_foto)) {
                die("Erro ao salvar a imagem no servidor.");
            }
        } else {
            die("Formato de imagem inválido. Envie apenas JPG ou PNG.");
        }
    }

   
    /*
    $pdo = new PDO('mysql:host=localhost;dbname=seu_banco', 'usuario', 'senha');
    
    $sql = "INSERT INTO usuarios (tipo, nome, email, senha, telefone, redes_sociais, cnpj, chave_pix, foto, pref_especie, pref_porte, pref_raca, pref_cor) 
            VALUES (:tipo, :nome, :email, :senha, :telefone, :redes_sociais, :cnpj, :chave_pix, :foto, :pref_especie, :pref_porte, :pref_raca, :pref_cor)";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':tipo' => $tipo_usuario,
        ':nome' => $nome,
        ':email' => $email,
        ':senha' => $senha_hash,
        ':telefone' => $telefone,
        ':redes_sociais' => $redes_sociais,
        ':cnpj' => $cnpj,
        ':chave_pix' => $chave_pix,
        ':foto' => $caminho_foto,
        ':pref_especie' => $pref_especie,
        ':pref_porte' => $pref_porte,
        ':pref_raca' => $pref_raca,
        ':pref_cor' => $pref_cor
    ]);
    */

    echo "<h3>Cadastro realizado com sucesso!</h3>";
    echo "<p>Perfil: <strong>$tipo_usuario</strong></p>";
    if ($caminho_foto) {
        echo "<p>Foto salva em: $caminho_foto</p>";
    }
}
?>