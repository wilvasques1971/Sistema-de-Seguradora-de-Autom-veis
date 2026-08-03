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

    EXLUIR AUTOMOVEL POR CODIGO
    <br>
    <br>
    <div>
        <form action="cadastro_del_pro.php"method="post" >
        <input type="text" name="COD" id="COD">
        <label ></label>
        
        <input type="submit" name="Consultar">
        </form>  
    </div>
    <a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
</body>
</html>