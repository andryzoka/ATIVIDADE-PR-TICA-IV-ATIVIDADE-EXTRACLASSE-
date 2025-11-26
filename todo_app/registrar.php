<?php
session_start();
require_once __DIR__ . "/includes/conexao.php";

// Se já estiver logadovai pro index
if (isset($_SESSION["usuario_id"])) {
    header("Location: index.php");
    exit;
}

$erro = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $nome = trim($_POST["nome"]);
    $email = trim($_POST["email"]);
    $senha = trim($_POST["senha"]);

    if (empty($nome) || empty($email) || empty($senha)) {
        $erro = "Preencha todos os campos.";
    } else {
        $sql = "SELECT * FROM usuarios WHERE email = ?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$email]);

        if ($stmt->rowCount() > 0) {
            $erro = "E-mail já cadastrado.";
        } else {
            $senhaHash = password_hash($senha, PASSWORD_DEFAULT);

            $sql = "INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)";
            $stmt = $pdo->prepare($sql);

            if ($stmt->execute([$nome, $email, $senhaHash])) {
                header("Location: login.php");
                exit;
            } else {
                $erro = "Erro ao registrar usuário.";
            }
        }
    }
}

// HEADER 
include __DIR__ . "/includes/header.php";
?>

<link rel="stylesheet" href="assets/style.css">

<div class="caixa-tarefa">
    <h2 class="titulo-tarefa">Registrar Usuário</h2>

    <?php if (!empty($erro)): ?>
        <p style="color:red;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <form method="POST">
        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">Nome:</label>
            <input type="text" name="nome" required class="campo-tarefa">
        </div>

        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">E-mail:</label>
            <input type="email" name="email" required class="campo-tarefa">
        </div>

        <div class="grupo-tarefa">
            <label class="rotulo-tarefa">Senha:</label>
            <input type="password" name="senha" required class="campo-tarefa">
        </div>

        <button type="submit" class="botao-salvar">Cadastrar</button>
    </form>

    <a href="login.php" class="link-voltar">Já possui conta? Entrar</a>
</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
