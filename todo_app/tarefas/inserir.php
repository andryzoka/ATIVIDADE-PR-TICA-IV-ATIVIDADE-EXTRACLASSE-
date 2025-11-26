<?php
session_start();

// Se não estiver logado, volta para o login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../includes/conexao.php";

// Carrega header e navbar
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/navbar.php";

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $titulo = trim($_POST["titulo"]);
    $descricao = trim($_POST["descricao"]);
    $usuario_id = $_SESSION["usuario_id"];

    if (empty($titulo)) {
        $erro = "Digite um título para a tarefa.";
    } else {
        $sql = "INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$usuario_id, $titulo, $descricao])) {
            header("Location: ../index.php");
            exit;
        } else {
            $erro = "Erro ao inserir tarefa.";
        }
    }
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="caixa-tarefa">

    <h2 class="titulo-tarefa">Criar Nova Tarefa</h2>

    <?php if (!empty($erro)): ?>
        <p style="color: #c0392b; font-weight: bold;">
            <?= htmlspecialchars($erro) ?>
        </p>
    <?php endif; ?>

    <form method="POST">

        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">Título:</label>
            <input type="text" name="titulo" required class="campo-tarefa">
        </div>

        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">Descrição:</label>
            <textarea name="descricao" class="campo-tarefa-grande"></textarea>
        </div>

        <button type="submit" class="botao-salvar">Salvar</button>
    </form>

    <a href="../index.php" class="link-voltar">← Voltar</a>

</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
