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
    Seguradora Senac - Consulta por Codigo de Ocorrencia
    <hr>
    <br><br><br><br>
    

    <?php
        $COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_ocor ="SELECT * FROM OCORRENCIA WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_ocor);
    ?>  
        <form action="./ocorrencia_alt_atualiza.php"method="post">
        <?php
        if($row_ocor = mysqli_fetch_assoc($resultado)){

           echo"<label for=''>CODIGO</label>";
           echo" <input type='number' name='COD' id='COD' placeholder='".$row_ocor['COD']."'>";
           echo"<label for=''>DATA</label>";
           echo" <input type='text' name='DATA' id='DATA' placeholder='".$row_ocor['DATA']."'>";
           echo"<label for=''>LOCAL</label>";
           echo" <input type='text' name='LOCAL' id='LOCAL' placeholder='".$row_ocor['LOCAL']."'>";
           echo"<label for=''>DESCRICAO</label>";
           echo" <input type='text' name='DESCRICAO' id='DECRICAO' placeholder='".$row_ocor['DESCRICAO']."'>";
           echo"<label for=''>HORARIO</label>";
           echo" <input type='text' name='HORARIO' id='HORARIO' placeholder='".$row_ocor['HORARIO']."'>";

           echo"<input type='submit' nome='Atualizar' Value ='Atualizar'>";

         }else{
           echo"Codigo INVALIDO";
         }
         ?>
         </form>
    
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
   
</body>
</html>