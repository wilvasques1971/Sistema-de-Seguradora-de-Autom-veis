<?php
session_start();
include_once("../conexao.php");

$DATA = filter_input(INPUT_POST,'DATA',FILTER_SANITIZE_STRING);
$LOCAL = filter_input(INPUT_POST,'LOCAL',FILTER_SANITIZE_STRING);
$DESCRICAO = filter_input(INPUT_POST,'DESCRICAO',FILTER_SANITIZE_STRING);
$HORARIO = filter_input(INPUT_POST,'HORARIO',FILTER_SANITIZE_STRING);

$FK_AUTOMOVEL_COD = isset($_POST['FK_AUTOMOVEL_COD']) && $_POST['FK_AUTOMOVEL_COD'] !== ''
    ? intval($_POST['FK_AUTOMOVEL_COD'])
    : null;

$result_ocor = "INSERT INTO OCORRENCIA(DATA,LOCAL,DESCRICAO,HORARIO,FK_AUTOMOVEL_COD) 
VALUES('$DATA','$LOCAL','$DESCRICAO','$HORARIO',".
    ($FK_AUTOMOVEL_COD !== null ? $FK_AUTOMOVEL_COD : "NULL").")";

$resultado=mysqli_query($conn,$result_ocor);
$codOcorrencia = mysqli_insert_id($conn);

if(mysqli_affected_rows($conn) == 1){
     $_SESSION['msg']="<h2> <p> OCORRENCIA  CADASTRADO COM SUCESSO!!!</p></h2> ";      
}else{
    $_SESSION['msg']="<h2> <p> OCORRENCIA  NÃO CADASTRADO: ".mysqli_error($conn)."</p></h2> ";
}

if(isset($_FILES['fotos'])){
    $diretorio = "../upload/";
    foreach($_FILES['fotos']['tmp_name'] as $key => $tmp){
        if($tmp != ""){
            $extensao = pathinfo($_FILES['fotos']['name'][$key], PATHINFO_EXTENSION);
            $novoNome = $codOcorrencia . "_" . uniqid() . "." . $extensao;
            move_uploaded_file($tmp, $diretorio . $novoNome);
            $sqlFoto = "INSERT INTO FOTO_OCORRENCIA
                        (COD_OCORRENCIA,FOTO)
                        VALUES
                        ('$codOcorrencia','$novoNome')";
            mysqli_query($conn,$sqlFoto);
        }
    }
}

header("location:cadastro_ocorrencia.php");
exit;
?>