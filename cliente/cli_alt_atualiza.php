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
    Seguradora Senac - Atualizacao de Dados do Cliente
    <hr>
    <br><br><br><br>
    <?php
       $COD=$_POST['COD'];
       $NOME=$_POST['NOME'];
       $RG=$_POST['RG'];
       $CPF=$_POST['CPF'];
       $TELEFONE=$_POST['TELEFONE'];

                         
        $result_cliente ="UPDATE CLIENTE SET NOME='$NOME',RG='$RG',CPF='$CPF',TELEFONE='$TELEFONE' WHERE COD='$COD'";
        $resultado = mysqli_query($conn,$result_cliente);
        

        if(mysqli_affected_rows($conn)){
            echo "Cliente Atualizado com Sucesso!!! ";
           
 
         }else{
           echo"Cliente Nao Encontrado";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px"> </a>
   
</body>
</html>