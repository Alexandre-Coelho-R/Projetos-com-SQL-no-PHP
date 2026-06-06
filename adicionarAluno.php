<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Aluno</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

    <h1>Adicionar aluno</h1>

    <form action="insertAluno.php" method="post">

        <p>Nome: </p><br>
        <input type="text" name="nome" value=""><br><br>

        <p>Sexo:</p><br>
        <select name="sexo">
            <option value="M">M</option>
            <option value="F">F</option>
        </select><br><br>

        <p>Turma:</p><br>
        <input type="text" name="turma" value=""><br><br>

        <input type="submit" value="Salvar">

    </form>

    <br>

        <a href="alunos.php">Voltar</a>

</body>
</html>