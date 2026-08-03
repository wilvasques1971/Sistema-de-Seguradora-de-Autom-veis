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
        $COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_cliente ="SELECT * FROM CLIENTE WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_cliente);
    ?>  
        <form action="./cli_alt_atualiza.php"method="post">
        <?php
        if($row_cliente = mysqli_fetch_assoc($resultado)){

           echo"<label for=''>CODIGO</label>";
           echo" <input type='number' name='COD' id='COD' placeholder='".$row_cliente['COD']."'>";
           echo"<label for=''>NOME</label>";
           echo" <input type='text' name='NOME' id='NOME' placeholder='".$row_cliente['NOME']."'>";
           echo"<label for=''>RG</label>";
           echo" <input type='text' name='RG' id='RG' placeholder='".$row_cliente['RG']."'>";
           echo"<label for=''>CPF</label>";
           echo" <input type='text' name='CPF' id='CPF' placeholder='".$row_cliente['CPF']."'>";
           echo"<label for=''>TELEFONE</label>";
           echo" <input type='text' name='TELEFONE' id='TELEFONE' placeholder='".$row_cliente['TELEFONE']."'>";

           echo"<input type='submit' nome='Atualizar' Value ='Atualizar'>";

         }else{
           echo"Codigo INVALIDO";
         }
         ?>
         </form>
    
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>