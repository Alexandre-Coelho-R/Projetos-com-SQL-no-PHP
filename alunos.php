<?php
    include "sahur.php";

    $conn = conectar_bd();

    if (isset($_POST["filtro"])){
        $sql = "SELECT * FROM alunos WHERE sexo = :valor";
        $select = $conn -> prepare($sql);
        $select -> bindParam(":valor", $_POST["filtro"]);
        $select -> execute();
    } else {
        $sql = "SELECT * FROM alunos";
        $select = $conn -> query($sql);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cabello</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <form action="" method="post">
        <label for="filtro">Escreva o filtro de valor: </label>
        <select name="filtro">
            <option value="M">M</option>
            <option value="F">F</option>
        </select>
        <input type="submit">
    </form>
    
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nome</th>
                <th>Sexo</th>
                <th>Turma</th>
                <th>Edição</th> 
            </tr>
        </thead>
        <tbody>
            <?php
            while ($linha = $select -> fetch()){
                echo"
                <tr>
                <td>{$linha['id']}</td>
                <td>{$linha['nome']}</td>
                <td>{$linha['sexo']}</td>
                <td>{$linha['turma']}</td>
                <td>
                <a href='alterarAlunos.php?id={$linha['id']}'>Editar</a>
                <a href='excluirAlunos.php?id={$linha['id']}'>Remover</a>
                </td>
                </tr>
                ";
            }
            ?>
        </tbody>      
    </table>
    <a href='adicionarAlunos.php'><p>Adicionar linha</p></a>
</body>
</html>