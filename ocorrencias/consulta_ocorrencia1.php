<?php
session_start();
include_once("../conexao.php")

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tela de Buscar</title>
</head>
<body>
<img src="../img/img_cliente.jpg" alt="" width="25%" height="25%"><br>
    <div>
        <form action="consulta_ocorrencia2.php"method="post" >
        <label >Codigo</label>
        <input type="text" name="COD" id="COD" placeholder="Digite o Codigo">
        <input type="submit" name="Consultar" >
        </form>  
    </div>
    <br>
    <br>
    <div>
        <form action="consulta_ocorrenciax.php"method="post" >
        <label >Consulta Todos as Ocorrencias</label>
        
        <input type="submit" name="Consultar">
        </form>  
    </div>
    <a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
</body>
</html>