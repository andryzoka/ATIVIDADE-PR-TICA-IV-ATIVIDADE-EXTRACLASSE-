<?php
session_start();

// Se não estiver logado, volta para o login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: login.php");
    exit;
}

require_once __DIR__ . "/includes/conexao.php";

$usuario_id = $_SESSION["usuario_id"];

// Layout
include __DIR__ . "/includes/header.php";
include __DIR__ . "/includes/navbar.php";
?>

<link rel="stylesheet" href="assets/style.css">

<div class="container">
<?php
/* ========== DADOS DO GRAFICO ========== */

// Contar pendentes
$sql = "SELECT COUNT(*) AS total_pendentes
        FROM tarefas
        WHERE usuario_id = ? AND concluida = 0";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$totalPendentes = (int) $stmt->fetchColumn();

// Contar concluídas
$sql = "SELECT COUNT(*) AS total_concluidas
        FROM tarefas
        WHERE usuario_id = ? AND concluida = 1";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$totalConcluidas = (int) $stmt->fetchColumn();

/* ==========LISTAR PENDENTES ========== */

$sql = "SELECT id, titulo, descricao, data_criacao
        FROM tarefas
        WHERE usuario_id = ? AND concluida = 0
        ORDER BY data_criacao ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute([$usuario_id]);
$tarefasPendentes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

    <h2 style="color:#6d8750; font-size:28px; font-weight:700;">Dashboard de Tarefas</h2>

    <div style="display:flex; justify-content:center; margin-bottom:15px;">
        <canvas id="graficoTarefas" width="260" height="260"></canvas>
    </div>

    <script>
    const ctx = document.getElementById('graficoTarefas');

    new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Pendentes', 'Concluídas'],
            datasets: [{
                data: [<?= $totalPendentes ?>, <?= $totalConcluidas ?>],
                backgroundColor: [
                    '#ffe1f2', // Rosa (pendentes)
                    '#e8ffd8'  // Verde(concluídas)
                ],
                borderColor: [
                    '#f5c9e0',
                    '#c9efb6'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: false,
            maintainAspectRatio: true,
            plugins: {
                legend: { 
                    position: 'bottom',
                    labels: {
                        color: '#6d8750',
                        font: { size: 14 }
                    }
                }
            }
        }
    });
    </script>

    <p style="text-align:center; margin-top: 10px; color:#6d8750; font-size:17px;">
        Você tem <strong><?= $totalPendentes ?></strong> tarefa(s) pendente(s) e 
        <strong><?= $totalConcluidas ?></strong> concluída(s).
    </p>

    <hr>

    <a href="tarefas/inserir.php" style="color:#6d8750;">+ Nova Tarefa</a> |
    <a href="listar.php" style="color:#6d8750;">Gerenciar todas as tarefas</a>
    <br><br>

    <h3 style="color:#6d8750;">Tarefas Pendentes</h3>

    <?php if (empty($tarefasPendentes)): ?>
        <p style="color:#78a15c;">Você não possui tarefas pendentes</p>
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
                       onclick="return confirm('Deseja realmente excluir esta tarefa?')"
                       class="excluir"
                       style="color:#c0392b;">
                       Excluir
                    </a>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>

</div>

<?php include __DIR__ . "/includes/footer.php"; ?>
