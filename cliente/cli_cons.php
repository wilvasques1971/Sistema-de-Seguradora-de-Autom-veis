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
    <title>Seguradora Senac</title>
</head>
<body>
    Seguradora Senac - Consulta por Codigo de Cliente
    <hr>
    <br><br><br><br>
    <img src="../img/img_cliente.jpg" alt="" width="25%" height="25%"><br>

    <?php
        $COD = filter_input( INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_cliente ="SELECT * FROM CLIENTE WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_cliente);
        

        if($row_cliente = mysqli_fetch_assoc($resultado)){
            echo "CODIGO  = ".$row_cliente['COD']."<BR>";
            echo "NOME = ".$row_cliente['NOME']."<BR>";
            echo "RG  = ".$row_cliente['RG']."<BR>";
            echo "CPF = ".$row_cliente['CPF']."<BR>";
            echo "TELEFONE  = ".$row_cliente['TELEFONE']."<BR>";
           
 
         }else{
           echo"Codigo INVALIDO";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>