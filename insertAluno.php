<?php
    include "sahur.php";

    $conn = conectar_bd();

    $sql = "INSERT INTO alunos (nome, sexo, turma)
            VALUES (:nome, :sexo, :turma)";

    $insert = $conn->prepare($sql);

    $insert->bindParam(":nome", $_POST["nome"]);
    $insert->bindParam(":sexo", $_POST["sexo"]);
    $insert->bindParam(":turma", $_POST["turma"]);

    $insert->execute();

    header("Location: alunos.php");
?>