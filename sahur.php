<?php
    function conectar_bd($parametros = ""){
        if ($parametros === "") $parametros = "pgsql:host=localhost;port=5432;
        dbname=projetinho_legal;user=postgres;password=postgres;";
        
        try {
            $conn = new PDO($parametros);
            return $conn;
        } catch (PDOException $e) {
            echo "Conexão com o servidor falhou. Tente novamente mais tarde.";
            exit;
        } 
    }
    
?>