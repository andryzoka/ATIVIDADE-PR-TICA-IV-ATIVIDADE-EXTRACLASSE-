<?php
session_start();
require_once __DIR__ . "/includes/conexao.php";

// Se já estiver logado vai pro index
if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    $sql = "SELECT * FROM usuarios WHERE email = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$email]);

    $usuario = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($usuario && password_verify($senha, $usuario["senha"])) {
        $_SESSION["usuario_id"] = $usuario["id"];
        header("Location: index.php");
        exit;
    } else {
        $erro = "E-mail ou senha incorretos.";
    }
}

// HEADER
include __DIR__ . "/includes/header.php";
?>

<link rel="stylesheet" href="assets/style.css">

<div class="caixa-tarefa">
    <h2 class="titulo-tarefa">Login</h2>

    <?php if (!empty($erro)): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">E-mail:</label>
            <input type="email" name="email" required class="campo-tarefa">
        </div>

        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">Senha:</label>
            <input type="password" name="senha" required class="campo-tarefa">
        </div>

        <button type="submit" class="botao-salvar">Entrar</button>
    </form>

    <a href="registrar.php" class="link-voltar">Ainda não possui conta? Registrar-se</a>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
