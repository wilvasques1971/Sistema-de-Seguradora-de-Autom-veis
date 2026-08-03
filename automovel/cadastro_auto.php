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
    <title>Document</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">

  
</head>
<body>

<?php
// session_start();

if(isset($_SESSION['msg'])){
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
};
?>

<div class="form-container">

    <form class="row g-3"  method="POST" action="cadastro_auto_pro.php">
      <label for="">CÓDIGO </label>
      <input type="text" name="COD" id="COD" placeholder="Digite seu código"><br>
        <div class="col-md-6">
          <label for="placa" class="form-label">PLACA</label>
          <input type="text" class="form-control" name="PLACA" id="PLACA" >
        </div>
  
        
        
        <div class="col-12">
        <label for="cliente" class="form-label">Cliente Proprietário</label>
        <select name="FK_CLIENTE_COD" id="cliente" class="form-select">
          <option value="">Selecione...</option>
          <?php
          $sql = "SELECT COD, NOME FROM CLIENTE ORDER BY NOME";
          $res = mysqli_query($conn, $sql);
          while($cliente = mysqli_fetch_assoc($res)){
              echo '<option value="'.$cliente['COD'].'">'.$cliente['NOME'].'</option>';
          }
          ?>
        </select>
      </div>
        
        
        
        <div class="col-12">
        <label for="renavan" class="form-label">RENAVAN</label>
          <input type="text" class="form-control" name="RENAVAN"  id="RENAVAN">
        </div>
        <div class="col-12">
        <label for="fabricante" class="form-label">FABRICANTE</label>
          <input type="text" class="form-control" name="FABRICANTE" id="FABRICANTE" placeholder="">
        </div>
        <div class="col-12">
        <label for="modelo" class="form-label">MODELO</label>
          <input type="text" class="form-control" name="MODELO" id="MODELO" placeholder="">
        </div>>
        <div class="col-12">
        <label for="ano" class="form-label">ANO</label>
          <input type="text" class="form-control" name="ANO" id="ANO" placeholder="">
        </div>>
       

   
       </div>
        <div class="col-12">
          <button type="submit" class="btn btn-primary">SALVAR</button>
        </div>

    
    
    
    
    

        
    </form>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
</body>
</html>
 



