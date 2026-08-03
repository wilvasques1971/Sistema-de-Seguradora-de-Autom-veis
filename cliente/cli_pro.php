<?php
session_start();
include_once("../conexao.php");

// $COD = filter_input(INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
//$NOME = filter_input(INPUT_POST,'NOME',FILTER_SANITIZE_STRING);
//$RG = filter_input(INPUT_POST,'RG',FILTER_SANITIZE_STRING);
//$CPF = filter_input(INPUT_POST,'CPF',FILTER_SANITIZE_STRING);
//$TELEFONE = filter_input(INPUT_POST,'TELEFONE',FILTER_SANITIZE_STRING);


$COD=$_POST['COD'];
$NOME=$_POST['NOME'];
$RG=$_POST['RG'];
$CPF=$_POST['CPF'];
$TELEFONE=$_POST['TELEFONE'];


$CEP=$_POST['CEP'];
$LOGRADOURO=$_POST['LOGRADOURO'];
$BAIRRO=$_POST['BAIRRO'];
$LOCALIDADE=$_POST['LOCALIDADE'];
$UF=$_POST['UF'];

$sql= "INSERT INTO CLIENTE(NOME,RG,CPF,TELEFONE,CEP,LOGRADOURO,BAIRRO,LOCALIDADE,UF)
VALUES('$NOME','$RG','$CPF','$TELEFONE','$CEP','$LOGRADOURO','$BAIRRO','$LOCALIDADE','$UF')";

$resultado=mysqli_query($conn,$sql);

if(mysqli_affected_rows($conn) == 1){
  
     $_SESSION['msg']="<h5> <p> USUÁRIO  CADASTRADO COM SUCESSO!!!</p></h5> ";      
}else{
    $_SESSION['msg']="<h5> <p> USUÁRIO  NÃO CADASTRADO!!!!!!</p></h5> ";
}
header("location:cli_cad.php");
exit;

?>



