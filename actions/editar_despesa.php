<?php
require '../config/conexao.php';

// Busca os dados da despesa
if (isset($_GET['id'])) {

    $id = $_GET['id'];

    $sql = "SELECT * FROM despesas WHERE id = ?";
    $buscaValor = $pdo->prepare($sql);
    $buscaValor->execute([$id]);

    $despesa = $buscaValor->fetch(PDO::FETCH_ASSOC); 
}

// Atualiza os dados a despesa
if ($_SERVER['REQUEST_METHOD'] == 'POST') {

    $descricao = $_POST['descricao'];
    $categoria = $_POST['categoria'];
    $valor = $_POST['valor'];
    $data = $_POST['data'];

    $sql = "UPDATE despesas 
            SET descricao = ?, categoria = ?, valor = ?, data = ?
            WHERE id = ?";

    $editaDespesa = $pdo->prepare($sql);
    $editaDespesa->execute([$descricao, $categoria, $valor, $data, $id]);

    header("Location: ../index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
   <link rel="stylesheet" href="../assets/css/style.css">
</head>

<form method="POST">
    <h2>Editar Despesa</h2>
    <input type="text" name="descricao" value="<?php echo $despesa['descricao']; ?>" required><br><br>

    <select class="categoria" name="categoria" required>
       <option value="Alimentação" <?php if($despesa['categoria'] == "Alimentação") echo "selected"; ?>>Alimentação</option>
       <option value="Transporte" <?php if($despesa['categoria'] == "Transporte") echo "selected"; ?>>Transporte</option>
       <option value="Lazer" <?php if($despesa['categoria'] == "Lazer") echo "selected"; ?>>Lazer</option>
       <option value="Estudos" <?php if($despesa['categoria'] == "Estudos") echo "selected"; ?>>Estudos</option>
       <option value="Investimentos" <?php if($despesa['categoria'] == "Saude") echo "selected"; ?>>Saude</option>
       <option value="Autocuidado" <?php if($despesa['categoria'] == "Autocuidado") echo "selected"; ?>>Autocuidado</option>
    </select><br><br>

    <input type="number" step="0.01" name="valor"
           value="<?php echo $despesa['valor']; ?>" required><br><br>

    <input type="date" name="data"
           value="<?php echo $despesa['data']; ?>" required><br><br>

    <button type="submit" class="btn btn-salvar">Atualizar</button>

</form>
</html>