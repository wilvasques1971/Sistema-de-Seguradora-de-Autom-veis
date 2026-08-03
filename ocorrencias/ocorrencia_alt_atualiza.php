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
    Seguradora Senac - Atualizacao de Dados da OCORRENCIA
    <hr>
    <br><br><br><br>
    <?php
       $COD=$_POST['COD'];
       $DATA=$_POST['DATA'];
       $LOCAL=$_POST['LOCAL'];
       $DESCRICAO=$_POST['DESCRICAO'];
       $HORARIO=$_POST['HORARIO'];
      
                         
        $result_ocor ="UPDATE OCORRENCIA SET DATA='$DATA',LOCAL='$LOCAL',DESCRICAO='$DESCRICAO',HORARIO='$HORARIO' WHERE COD='$COD'";
        $resultado = mysqli_query($conn,$result_ocor);
        

        if(mysqli_affected_rows($conn)){
            echo "Cliente Atualizado com Sucesso!!! ";
           
 
         }else{
           echo"Cliente Nao Encontrado";
         }

        
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px"> </a>
   
</body>
</html>