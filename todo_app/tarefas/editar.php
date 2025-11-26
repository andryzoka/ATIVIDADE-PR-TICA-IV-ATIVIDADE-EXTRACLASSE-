<?php
session_start();

// Se não estiver logado, volta para o login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}

require_once __DIR__ . "/../includes/conexao.php";

// Layout (header + navbar)
include __DIR__ . "/../includes/header.php";
include __DIR__ . "/../includes/navbar.php";

$usuario_id = $_SESSION["usuario_id"];
$erro = "";
$tarefa = null;

// Se veio pela URL (GET) carrega dados da tarefa
if ($_SERVER["REQUEST_METHOD"] === "GET") {

    if (!isset($_GET["id"])) {
        header("Location: ../index.php");
        exit;
    }

    $id = (int) $_GET["id"];

    $sql = "SELECT id, titulo, descricao 
            FROM tarefas 
            WHERE id = ? AND usuario_id = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $usuario_id]);
    $tarefa = $stmt->fetch(PDO::FETCH_ASSOC);

    // Se não achou tarefa ou não é do usuário, volta
    if (!$tarefa) {
        header("Location: ../index.php");
        exit;
    }

// Se veio via POST  salvar alterações
} elseif ($_SERVER["REQUEST_METHOD"] === "POST") {

    $id = (int) $_POST["id"];
    $titulo = trim($_POST["titulo"]);
    $descricao = trim($_POST["descricao"] ?? "");

    if (empty($titulo)) {
        $erro = "Digite um título para a tarefa.";
    } else {
        $sql = "UPDATE tarefas 
                SET titulo = ?, descricao = ?
                WHERE id = ? AND usuario_id = ?";
        $stmt = $pdo->prepare($sql);

        if ($stmt->execute([$titulo, $descricao, $id, $usuario_id])) {
            header("Location: ../listar.php");
            exit;
        } else {
            $erro = "Erro ao atualizar tarefa.";
        }
    }

    // Se teve erro mantém valores no form
    $tarefa = [
        "id" => $id,
        "titulo" => $titulo,
        "descricao" => $descricao
    ];
}
?>

<link rel="stylesheet" href="../assets/style.css">

<div class="caixa-tarefa">
    <h2 class="titulo-tarefa">Editar Tarefa</h2>

    <?php if (!empty($erro)): ?>
        <p style="color:#c0392b; font-weight:bold;"><?= htmlspecialchars($erro) ?></p>
    <?php endif; ?>

    <?php if ($tarefa): ?>
        <form method="POST">
            <input type="hidden" name="id" value="<?= htmlspecialchars($tarefa["id"]) ?>">

            <div class="grupo-tarefa">
                <label class="rotulo-tarefa">Título:</label>
                <input type="text" name="titulo"
                       value="<?= htmlspecialchars($tarefa["titulo"]) ?>"
                       required
                       class="campo-tarefa">
            </div>

            <div class="grupo-tarefa">
                <label class="rotulo-tarefa">Descrição:</label>
                <textarea name="descricao"
                          rows="4"
                          class="campo-tarefa-grande"><?= htmlspecialchars($tarefa["descricao"]) ?></textarea>
            </div>

            <button type="submit" class="botao-salvar">Salvar alterações</button>
        </form>
    <?php endif; ?>

    <a href="../listar.php" class="link-voltar">← Voltar</a>
</div>

<?php include __DIR__ . "/../includes/footer.php"; ?>
