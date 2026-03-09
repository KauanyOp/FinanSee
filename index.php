<?php
require 'config/conexao.php'; 

// Busca todas as despesas
$sql = "SELECT * FROM despesas ORDER BY data DESC";
$consulta = $pdo->query($sql);
$despesas = $consulta->fetchAll(PDO::FETCH_ASSOC); 

// Calcula total geral 
$sqlTotal = "SELECT SUM(valor) as total FROM despesas";
$total = $pdo->query($sqlTotal);
$totalGeral = $total->fetch(PDO::FETCH_ASSOC)['total']; 
?>

<!DOCTYPE html>
<html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="assets/css/style.css">
    <title>FinanSee</title>
</head>
<body>

    <h1 >FinanSee - Controle de Gastos</h1>
    <h2 class="total">Total de Gastos <br> <b class="total-valor">R$ <?= number_format($totalGeral ?? 0, 2, ',', '.') ?></b></h2>

<table>
    <tr>
        <th>Descrição</th>
        <th>Categoria</th>
        <th>Valor</th>
        <th>Data</th>
        <th>Ações</th>
    </tr>

    <!-- Lista as despesas na tabela --> 
    <?php foreach ($despesas as $despesa): ?>
        <tr>
            <td><?php echo $despesa['descricao'] ?></td> 
            <td><?php echo $despesa['categoria'] ?></td>
            <td>R$ <?php echo number_format($despesa['valor'], 2, ',', '.') ?></td>
            <td><?php echo date('d/m/Y', strtotime($despesa['data'])) ?></td>
            <td class="acoes">
              <a href="actions/excluir_despesa.php?id=<?php echo $despesa['id'] ?>" 
              onclick="return confirm('Tem certeza que deseja excluir?')" class="btn btn-excluir">
                 Excluir
              </a>
              <a href="actions/editar_despesa.php?id=<?php echo $despesa['id'] ?>" class="btn btn-editar">
                 Editar
              </a>
            </td>
        </tr>
    <?php endforeach; ?> 

</table>

<a href="actions/nova_despesa.php" class="btn btn-add"> + Nova Despesa</a>

</body>
</html>