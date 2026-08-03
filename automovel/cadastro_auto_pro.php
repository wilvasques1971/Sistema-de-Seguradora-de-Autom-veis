<?php
session_start();
include_once("../conexao.php");

// $COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
$PLACA = filter_input(INPUT_POST,'PLACA',FILTER_SANITIZE_STRING);
$RENAVAN = filter_input(INPUT_POST,'RENAVAN',FILTER_SANITIZE_STRING);
$FABRICANTE = filter_input(INPUT_POST,'FABRICANTE',FILTER_SANITIZE_STRING);
$MODELO = filter_input(INPUT_POST,'MODELO',FILTER_SANITIZE_STRING);
$ANO = filter_input(INPUT_POST,'ANO',FILTER_SANITIZE_STRING);
$FK_CLIENTE_COD = filter_input(INPUT_POST,'FK_CLIENTE_COD',FILTER_SANITIZE_NUMBER_INT);

$result_cliente = "INSERT INTO AUTOMOVEL(PLACA,RENAVAN,FABRICANTE,MODELO,ANO,FK_CLIENTE_COD) VALUES('$PLACA','$RENAVAN','$FABRICANTE','$MODELO','$ANO','$FK_CLIENTE_COD')";

$resultado=mysqli_query($conn,$result_cliente);

if(mysqli_affected_rows($conn) == 1){
   //if($conn->affected_rows==1){ troquei pela linha acima sugestao GPT mas nao fez nenhuma diferença
     $_SESSION['msg']="<h2> <p> AUTOMOVEL  CADASTRADO COM SUCESSO!!!</p></h2> ";      
}else{
    $_SESSION['msg']="<h2> <p> AUTOMOVEL  NÃO CADASTRADO!!!!!!</p></h2> ";
}
header("location:cadastro_auto.php");
exit;


?>



