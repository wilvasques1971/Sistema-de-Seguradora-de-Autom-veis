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
    <title>Seguradora Senac Ocorrencias</title>
</head>
<body>
    Seguradora Senac - Consulta por Codigo de Ocorrencias
    <hr>
    <br><br><br><br>


    <?php
         $result_ocor ="SELECT * FROM OCORRENCIA";
        $resultado = mysqli_query($conn,$result_ocor);


        while($row_ocor = mysqli_fetch_assoc($resultado)){
            echo "CODIGO  = ".$row_ocor['COD']."<BR> <hr>";
            echo "DATA = ".$row_ocor['DATA']."<BR>";
            echo "LOCAL  = ".$row_ocor['LOCAL']."<BR>";
            echo "DESCRICAO = ".$row_ocor['DESCRICAO']."<BR>";
            echo "HORARIO  = ".$row_ocor['HORARIO']."<BR> <hr>";
           
 
         
         }
    ?>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>