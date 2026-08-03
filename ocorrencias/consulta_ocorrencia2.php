<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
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
    Seguradora Senac - Consulta por Codigo da Ocorrencia
    <hr>
    <br><br><br><br>

   <?php
$COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);

$result_ocorre = "SELECT C.NOME, A.PLACA, A.MODELO, O.COD, O.DATA, O.LOCAL, O.DESCRICAO, O.HORARIO 
                    FROM OCORRENCIA O 
                    INNER JOIN AUTOMOVEL A ON O.FK_AUTOMOVEL_COD = A.COD 
                    INNER JOIN CLIENTE C ON A.FK_CLIENTE_COD = C.COD 
                    WHERE O.COD = $COD";

$resultado = mysqli_query($conn,$result_ocorre);

if($row_corre = mysqli_fetch_assoc($resultado)){
    echo "CODIGO = ".$row_corre['COD']."<br>";
    echo "CLIENTE = ".$row_corre['NOME']."<br>";
    echo "PLACA = ".$row_corre['PLACA']."<br>";
    echo "MODELO = ".$row_corre['MODELO']."<br>";
    echo "DATA = ".$row_corre['DATA']."<br>";
    echo "LOCAL = ".$row_corre['LOCAL']."<br>";
    echo "DESCRICAO = ".$row_corre['DESCRICAO']."<br>";
    echo "HORARIO = ".$row_corre['HORARIO']."<br><br>";

    echo "<h3>Fotos da Ocorrência</h3>";
    $sqlFotos = "SELECT * FROM FOTO_OCORRENCIA
                 WHERE COD_OCORRENCIA=".$row_corre['COD'];
    $resultadoFotos = mysqli_query($conn,$sqlFotos);
    if(mysqli_num_rows($resultadoFotos) > 0){
        while($foto = mysqli_fetch_assoc($resultadoFotos)){
            echo "<img src='../upload/".$foto['FOTO']."' width='350' style='margin:10px;border:1px solid #ccc;border-radius:15px;'>";
        }
    }else{
        echo "Nenhuma foto cadastrada.";
    }
}else{
    echo "Código inválido.";
}
?>


<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>

</body>
</html>