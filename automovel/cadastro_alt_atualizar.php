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
       $PLACA=$_POST['PLACA'];
       $RENAVAN=$_POST['RENAVAN'];
       $FABRICANTE=$_POST['FABRICANTE'];
       $MODELO=$_POST['MODELO'];
       $ANO=$_POST['ANO'];

                         
        $result_auto ="UPDATE AUTOMOVEL SET PLACA='$PLACA',RENAVAN='$RENAVAN',FABRICANTE='$FABRICANTE',MODELO='$MODELO',ANO='$ANO' WHERE COD='$COD'";
        $resultado = mysqli_query($conn,$result_auto);
        

        if(mysqli_affected_rows($conn)){
            echo "Cliente Atualizado com Sucesso!!! ";
           
 
         }else{
           echo"Cliente Nao Encontrado";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px"> </a>
   
</body>
</html>