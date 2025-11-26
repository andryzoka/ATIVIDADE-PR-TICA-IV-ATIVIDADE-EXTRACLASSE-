<?php
session_start();

// Se não estiver logado, volta para o login
if (!isset($_SESSION["usuario_id"])) {
    header("Location: ../login.php");
    exit;
}

// Verifica se veio o ID pela URL
if (!isset($_GET["id"])) {
    header("Location: ../index.php");
    exit;
}

require_once __DIR__ . "/../includes/conexao.php";

$usuario_id = $_SESSION["usuario_id"];
$id = (int) $_GET["id"]; // força pra número, por segurança

// Remove apenas se a tarefa for do usuário logado
$sql = "DELETE FROM tarefas WHERE id = ? AND usuario_id = ?";
$stmt = $pdo->prepare($sql);
$stmt->execute([$id, $usuario_id]);

// Volta pra página inicial
header("Location: ../index.php");
exit;
