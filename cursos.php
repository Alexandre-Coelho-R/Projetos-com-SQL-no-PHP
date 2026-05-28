<?php
    include "sahur.php";

    $conn = conectar_bd();

    if (isset($_GET["filtro"])){
        $sql = "SELECT * FROM cursos WHERE (valor <= :valor)";
        $select = $conn -> prepare($sql);
        $select -> bindParam(":valor", $_GET["filtro"]);
        $select -> execute();
    } else {
        $sql = "SELECT * FROM cursos";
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
    <form action="" method="get">
        <label for="filtro">Escreva o filtro de valor:</label>
        <input type="text" name="filtro">
    </form>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Título</th>
                <th>Descrição</th>
                <th>Valor</th>
                <th>Edição</th> 
            </tr>
        </thead>
        <tbody>
            <?php
            while ($linha = $select -> fetch()){
                echo"
                <tr>
                <td>{$linha['id']}</td>
                <td>{$linha['titulo']}</td>
                <td>{$linha['descricao']}</td>
                <td>{$linha['valor']}</td>
                <td>
                <a href='cursos.php?funcao=editar&id={$linha['id']}'>Editar</a>
                <a href='cursos.php?funcao=remover&id={$linha['id']}'>Remover</a>
                </td>
                </tr>
                ";
            }
            ?>
        </tbody>
    </table>
    <a href='cursos.php?funcao=adicionar'><p>Adicionar linha</p></a>
</body>
</html>