<?php
require '../config/conexao.php'; 

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $sql = "DELETE FROM despesas WHERE id = ?";
    $excluiDespesa = $pdo->prepare($sql);
    $excluiDespesa->execute([$id]);
}

header("Location: ../index.php"); 
exit;