<?php
    include "sahur.php";

    $conn = conectar_bd();

    $sql = "SELECT * FROM alunos";
    $select = $conn -> query($sql);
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
    <!-- <form action="" method="post">
        <label for="filtro">Escreva o filtro de valor: </label>
        <input type="text" name="filtro">
    </form> -->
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
                <a href='alunos.php?id={$linha['id']}'>Editar</a>
                <a href='alunos.php?id={$linha['id']}'>Remover</a>
                </td>
                </tr>
                ";
            }
            ?>
        </tbody>      
    </table>
    <a href='alunos.php?id=''><p>Adicionar linha</p></a>
</body>
</html>