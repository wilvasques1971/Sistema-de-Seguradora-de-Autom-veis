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
    

    <?php
        $COD = filter_input( INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_cliente ="SELECT * FROM AUTOMOVEL WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_cliente);
        

        if($row_auto = mysqli_fetch_assoc($resultado)){
            echo "CODIGO  = ".$row_auto['COD']."<BR>";
            echo "PLACA = ".$row_auto['PLACA']."<BR>";
            echo "RENAVAN  = ".$row_auto['RENAVAN']."<BR>";
            echo "FABRICANTE = ".$row_auto['FABRICANTE']."<BR>";
            echo "MODELO  = ".$row_auto['MODELO']."<BR>";
            echo "ANO  = ".$row_auto['ANO']."<BR>";
           
 
         }else{
           echo"Codigo INVALIDO";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>