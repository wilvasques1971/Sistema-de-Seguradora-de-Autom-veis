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
    Seguradora Senac - Consulta por Codigo do Automovel
    <hr>
    <br><br><br><br>
    

    <?php
        $COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_cliente ="SELECT * FROM AUTOMOVEL WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_cliente);
    ?>  
        <form action="./cadastro_alt_atualizar.php"method="post">
        <?php
        if($row_cliente = mysqli_fetch_assoc($resultado)){

           echo"<label for=''>CODIGO</label>";
           echo" <input type='number' name='COD' id='COD' placeholder='".$row_cliente['COD']."'>";
           echo"<label for=''>PLACA</label>";
           echo" <input type='text' name='PLACA' id='PLACA' placeholder='".$row_cliente['PLACA']."'>";
           echo"<label for=''>RENAVAN</label>";
           echo" <input type='text' name='RENAVAN' id='RG' placeholder='".$row_cliente['RENAVAN']."'>";
           echo"<label for=''>FABRICANTE</label>";
           echo" <input type='text' name='FABRICANTE' id='FABRICANTE' placeholder='".$row_cliente['FABRICANTE']."'>";
           echo"<label for=''>MODELO</label>";
           echo" <input type='text' name='MODELO' id='MODELO' placeholder='".$row_cliente['MODELO']."'>";
           echo"<label for=''>ANO</label>";
           echo" <input type='text' name='ANO' id='ANO' placeholder='".$row_cliente['ANO']."'>";
           

           echo"<input type='submit' nome='Atualizar' Value ='Atualizar'>";

         }else{
           echo"Codigo INVALIDO";
         }
         ?>
         </form>
    
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>