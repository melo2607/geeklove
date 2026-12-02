<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$host = "mysql-docker";
$usuario = "geekuser";
$senha = "geek123";
$banco = "geeklove";

mysqli_report(MYSQLI_REPORT_OFF);
$conn = new mysqli($host,$usuario, $senha,$banco);

if ($conn->connect_error) {
    die("<h2>❌ Erro de conexão com o MySQL:</h2>" . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    die("<h2>⚠️ Acesso direto detetado.</h2>Volta para <a href='index.html'>index.html</a> e envia o formulário.");
}

if (empty($_POST['nome'])) {
    echo "<h2>❌ Nenhum dado chegou no PHP!</h2><pre>";
    print_r($_POST);
    echo "</pre>";
    exit;
}

$nome = trim($_POST['nome']);
$idade = (int) ($_POST['idade'] ?? 0);

// Junta os géneros de filmes selecionados com os favoritos (se preenchidos)
$filmes_arr =$_POST['filmes'] ?? [];
if (!empty($_POST['fav_filmes'])) {
    $filmes_arr[] = "Fav: " . trim($_POST['fav_filmes']);
}
$gostos_filme = implode(", ", $filmes_arr);

// Junta os géneros de música selecionados com os favoritos (se preenchidos)
$musicas_arr =$_POST['musicas'] ?? [];
if (!empty($_POST['fav_musicas'])) {
    $musicas_arr[] = "Fav: " . trim($_POST['fav_musicas']);
}
$gostos_musica = implode(", ", $musicas_arr);

// Insere nas colunas exatas da tabela geeklove.usuarios
$stmt =$conn->prepare("INSERT INTO usuarios (nome, idade, gostos_filme, gostos_musica) VALUES (?, ?, ?, ?)");
if (!$stmt) {
    die("<h2>❌ Erro ao preparar SQL:</h2>" . $conn->error);
}

$stmt->bind_param("siss", $nome,$idade, $gostos_filme,$gostos_musica);

if ($stmt->execute()) {
    echo "<div style='font-family: sans-serif; padding: 24px; background-color: #0b0f19; color: #f3f4f6; min-height: 100vh;'>";
    echo "<h2 style='color: #10b981;'>✅ Cadastro salvo no banco 'geeklove' com sucesso!</h2>";
    echo "<p><b>ID gerado:</b> " . $stmt->insert_id . "</p>";
    echo "<p><b>Nome:</b> " . htmlspecialchars($nome) . " \vert{} <b>Idade:</b> $idade</p>";
    echo "<p><b>Gostos de Filme:</b> " . htmlspecialchars($gostos_filme) . "</p>";
    echo "<p><b>Gostos de Música:</b> " . htmlspecialchars($gostos_musica) . "</p>";
    echo "<br><a href='index.html' style='color: #ff2a85; font-weight: bold;'>⬅️ Voltar para o formulário</a>";
    echo "</div>";
} else {
    echo "<h2>❌ Erro ao salvar no banco:</h2>" . $stmt->error;
}

$stmt->close();$conn->close();
?>