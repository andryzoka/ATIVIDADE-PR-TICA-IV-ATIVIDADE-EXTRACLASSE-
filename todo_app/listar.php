<?php
session_start();

if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/includes/conexao.php";

include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";

$usuario_id = $_SESSION["usuario_id"];

$status = $_GET["status"] ?? "todas"; // todas | pendentes | concluidas
$busca  = trim($_GET["busca"] ?? "");

$tarefasPendentes = [];
$tarefasConcluidas = [];

/* ========== PENDENTES ========== */
if ($status === "pendentes" || $status === "todas") {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao
            FROM tarefas
            WHERE usuario_id = ? AND concluida = 0";
    $params = [$usuario_id];

    if ($busca !== "") {
        $sql .= " AND descricao LIKE CONCAT('%', ?, '%')";
        $params[] = $busca;
    }

    $sql .= " ORDER BY data_criacao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tarefasPendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

/* ========== CONCLUÍDAS ========== */
if ($status === "concluidas" || $status === "todas") {
    $sql = "SELECT id, titulo, descricao, concluida, data_criacao
            FROM tarefas
            WHERE usuario_id = ? AND concluida = 1";
    $params = [$usuario_id];

    if ($busca !== "") {
        $sql .= " AND descricao LIKE CONCAT('%', ?, '%')";
        $params[] = $busca;
    }

    $sql .= " ORDER BY data_criacao DESC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $tarefasConcluidas = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>

<link rel="stylesheet" href="assets/style.css">

<div class="container">
    <h2 style="color:#6d8750; font-size:26px; font-weight:700;">Listar Tarefas</h2>

    <form method="GET" style="margin-bottom: 20px; display:flex; flex-wrap:wrap; gap:10px; align-items:center;">
        <div>
            <label style="font-weight:600; color:#555;">Status:</label><br>
            <select name="status" style="padding:6px; border-radius:6px; border:1px solid #ccc;">
                <option value="todas"      <?= $status === "todas" ? "selected" : "" ?>>Todas</option>
                <option value="pendentes"  <?= $status === "pendentes" ? "selected" : "" ?>>Somente Pendentes</option>
                <option value="concluidas" <?= $status === "concluidas" ? "selected" : "" ?>>Somente Concluídas</option>
            </select>
        </div>

        <div>
            <label style="font-weight:600; color:#555;">Buscar na descrição:</label><br>
            <input type="text" name="busca"
                   value="<?= htmlspecialchars($busca) ?>"
                   style="padding:6px; border-radius:6px; border:1px solid #ccc; min-width:220px;">
        </div>

        <div style="margin-top:18px;">
            <button type="submit"
                    style="padding:8px 14px; border:none; border-radius:8px; background:#6d8750; color:#fff; font-weight:600; cursor:pointer;">
                Filtrar
            </button>
        </div>
    </form>

    <a href="tarefas/inserir.php" style="color:#6d8750; font-weight:600;">+ Nova Tarefa</a> |
    <a href="index.php" style="color:#6d8750;">Voltar ao Dashboard</a>

    <hr>

    <?php if ($status === "pendentes" || $status === "todas"): ?>
        <h3 style="color:#6d8750; margin-top:20px;">Tarefas Pendentes</h3>

        <?php if (empty($tarefasPendentes)): ?>
            <p style="color:#78a15c;">Nenhuma tarefa pendente encontrada.</p>
        <?php else: ?>
            <?php foreach ($tarefasPendentes as $t): ?>
                <div class="card-tarefa pendente">
                    <h4 style="color:#6d8750;"><?= htmlspecialchars($t["titulo"]) ?></h4>
                    <p><?= nl2br(htmlspecialchars($t["descricao"])) ?></p>
                    <small style="color:#777;">Criada em: <?= $t["data_criacao"] ?></small><br>

                    <div class="links-tarefa">
                        <a href="tarefas/concluir.php?id=<?= $t['id'] ?>" style="color:#6d8750;">Concluir</a>
                        <a href="tarefas/editar.php?id=<?= $t['id'] ?>" style="color:#6d8750;">Editar</a>
                        <a href="tarefas/remover.php?id=<?= $t['id'] ?>"
                           onclick="return confirm('Deseja excluir esta tarefa?')"
                           class="excluir"
                           style="color:#c0392b;">
                           Excluir
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>

        <hr>
    <?php endif; ?>

    <?php if ($status === "concluidas" || $status === "todas"): ?>
        <h3 style="color:#6d8750; margin-top:20px;">Tarefas Concluídas</h3>

        <?php if (empty($tarefasConcluidas)): ?>
            <p style="color:#78a15c;">Nenhuma tarefa concluída encontrada.</p>
        <?php else: ?>
            <?php foreach ($tarefasConcluidas as $t): ?>
                <div class="card-tarefa concluida">
                    <h4 style="color:#6d8750;"><?= htmlspecialchars($t["titulo"]) ?></h4>
                    <p><?= nl2br(htmlspecialchars($t["descricao"])) ?></p>
                    <small style="color:#777;">Criada em: <?= $t["data_criacao"] ?></small><br>

                    <div class="links-tarefa">
                        <a href="tarefas/editar.php?id=<?= $t['id'] ?>" style="color:#6d8750;">Editar</a>
                        <a href="tarefas/remover.php?id=<?= $t['id'] ?>"
                           onclick="return confirm('Deseja realmente excluir esta tarefa?')"
                           class="excluir"
                           style="color:#c0392b;">
                           Excluir
                        </a>
                    </div>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    <?php endif; ?>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
