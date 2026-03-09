<?php
require '../config/conexao.php'; 

// Insere uma nova despesa 
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $descricao = $_POST['descricao'];
    $categoria = $_POST['categoria'];
    $valor = $_POST['valor'];
    $data = $_POST['data'];

    $sql = "INSERT INTO despesas (descricao, categoria, valor, data)
            VALUES (?, ?, ?, ?)";

    $enviaValor = $pdo->prepare($sql);
    $enviaValor->execute([$descricao, $categoria, $valor, $data]);

    header("Location: ../index.php");
    exit; 
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="../assets/css/style.css">
    <title>Nova Despesa</title>
</head>
<body>

<form method="POST">
    <h2>Nova Despesa</h2>
    <label>Descrição:</label><br>
    <input type="text" name="descricao" required><br><br>

    <label>Categoria:</label><br>
     <select class="categoria" name="categoria" required>
       <option value="Alimentação">Alimentação</option>
       <option value="Transporte">Transporte</option>
       <option value="Lazer">Lazer</option>
       <option value="Estudos">Estudos</option>
       <option value="Saude">Saúde</option>
       <option value="Autocuidado">Autocuidado</option>
     </select><br><br>

    <label>Valor:</label><br>
    <input type="number" step="0.01" name="valor" required><br><br>

    <label>Data:</label><br>
    <input type="date" name="data" required><br><br>

    <button type="submit" class=" btn btn-salvar">Salvar</button>
</form>

</body>
</html>