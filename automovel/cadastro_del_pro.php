<?php
session_start();
include_once("../conexao.php");

?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seguradora Senac Automovel</title>
</head>
<body>
    Seguradora Senac - Excluir por Codigo do Automovel
    <hr>
    <br><br><br><br>
    <?php
        $COD = filter_input( INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_auto ="DELETE FROM AUTOMOVEL WHERE COD = $COD";
        $resultado = mysqli_query($conn,$result_auto);
        

        if(mysqli_affected_rows($conn)){
            echo "Cliente Excluido com Sucesso!!! ";
           
 
         }else{
           echo"Cliente Nao Encontrado";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px"> </a>
   
</body>
</html>