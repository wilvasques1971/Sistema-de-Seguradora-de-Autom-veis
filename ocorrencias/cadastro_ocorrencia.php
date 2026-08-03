<?php
session_start();
include_once("../conexao.php"); // ajuste o caminho conforme sua estrutura de pastas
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
if(isset($_SESSION['msg'])){
    echo $_SESSION['msg'];
    unset($_SESSION['msg']);
};
?>

<div class="container mt-5">
      <div class="row justify-content-center">
          <div class="card shadow-lg">

                <div class="card-header bg-primary text-white">
                     <h3 class="text-center mb-0">
                        Incluir Ocorrência
                     </h3>
                </div>

          <form class="row g-3" method="POST" action="cadastro_ocorrencia_pro.php" enctype="multipart/form-data">

           <div class="col-12">
              <label for="automovel" class="form-label">AUTOMÓVEL</label>
              <select name="FK_AUTOMOVEL_COD" id="automovel" class="form-select">
                <option value="">Selecione...</option>
                <?php
                $sql = "SELECT COD, PLACA, MODELO FROM AUTOMOVEL ORDER BY PLACA";
                $res = mysqli_query($conn, $sql);
                while($auto = mysqli_fetch_assoc($res)){
                    echo '<option value="'.$auto['COD'].'">'.$auto['PLACA'].' - '.$auto['MODELO'].'</option>';
                }
                ?>
              </select>
           </div>

           <div class="mb-3">
              <label for="data" class="form-label">DATA</label>
              <input type="date" class="form-control" name="DATA" id="DATA" >
           </div>
           <div class="col-12">
              <label for="local" class="form-label">LOCAL</label>
              <input type="text" class="form-control" name="LOCAL"  id="LOCAL">
          </div>
          <div class="col-12">
             <label for="descricao" class="form-label">DESCRICAO</label>
             <input type="text" class="form-control" name="DESCRICAO" id="DESCRICAO" placeholder="">
          </div>
          <div class="col-12">
            <label for="modelo" class="form-label">HORARIO</label>
            <input type="time" class="form-control" name="HORARIO" id="HORARIO" placeholder="">
          </div>

          <div class="col-12">
            <label for="fotos" class="form-label">
                Fotos da Ocorrência
            </label>
            <input
                type="file"
                class="form-control"
                id="fotos"
                name="fotos[]"
                multiple
                accept=".jpg,.jpeg,.png">
          </div>

          <div class="col-12">
            <button type="submit" class="btn btn-primary">SALVAR</button>
         </div>
       </form>
   </div>
 </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
<a href="../index.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
</body>
</html>





