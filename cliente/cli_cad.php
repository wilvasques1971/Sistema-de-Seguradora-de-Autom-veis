<?php
session_start();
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

<div class="container mt-5">
    
    <div class="row justify-content-center">
          <div class="card shadow-lg">
              
                <div class="card-header bg-primary text-white">
                     <h3 class="text-center mb-0">
                        Incluir Cliente
                     </h3>
                </div>

    <form class="row g-3"  method="POST" action="cli_pro.php">
      
        <div class="col-md-6">
          <label for="nome" class="form-label">NOME</label>
          <input type="text" class="form-control" name="NOME" id="NOME" >
        </div>
        <div class="col-6">
          <label>RG</label>
          <input type="text" class="form-control" name="RG"  id="RG">
        </div>
        <div class="col-6">
          <label for="CPF">CPF</label>
          <input type="text" class="form-control" name="CPF" id="CPF" placeholder="">
        </div>
        <div class="col-md-6">
          <label for="inputCity" class="form-label">TELEFONE</label>
          <input type="fhone" class="form-control" name="TELEFONE"  id="TELEFONE">
        </div>
        
       <div>
       <fieldset>
        <legend>ENDEREÇO</legend>
          <label for="inputCity" class="form-label">CEP</label>
          <input type="text" class="form-control" name="CEP" id="CEP">
          <label>LOGRADOURO</label>
          <input type="text" class="form-control"name="LOGRADOURO" id="LOGRADOURO">
          <label for="inputCity" class="form-label">BAIRRO</label>
          <input type="text" class="form-control" name="BAIRRO"id="BAIRRO">
          <label for="inputCity" class="form-label">LOCALIDADE</label>
          <input type="text" class="form-control" name="LOCALIDADE"id="LOCALIDADE">
          <label for="inputCity" class="form-label">UF</label>
          <input type="text" class="form-control"name="UF" id="UF">
          
       </fieldset>
        
   
       </div>
        <div class="col-12">
          <button type="submit" class="btn btn-success me-2">SALVAR</button>
        </div>
        
        <div style="display: flex; justify-content: center; align-items: center; height: 20vh;">
        <a href="cliente.html">  <img src="../img/voltar.png" alt="" width="25px" height="25px">  </a>
        </div>
    </form>
  </div>
 </div>
</div>
 
    <script>
      //consulta cep via : https://viacep.com.br/ws/01001000/json/
      document.getElementById("CEP").addEventListener("keyup",function () {
          let cep = this.value.replace(/\D/g,'');
          if(cep.length !=8){
          return;
            }
            fetch(`https://viacep.com.br/ws/${cep}/json/`)
            .then(response =>response.json())
            .then(dados=> {
            if(dados.error){
            alert("Cep nao encontrado!!!");
            document.getElementById("LOGRADOURO").value="";
            document.getElementById("BAIRRO").value="";
            document.getElementById("LOCALIDADE").value="";
            document.getElementById("UF").value="";
            return;
            }
            // retorna resultado da api
            document.getElementById("LOGRADOURO").value = dados.logradouro;
            document.getElementById("BAIRRO").value = dados.bairro;
            document.getElementById("LOCALIDADE").value = dados.localidade;
            document.getElementById("UF").value = dados.uf;

            })
            .catch(function(){

            alert("Erro no acesso da API dos Correios");

            });

      });
    </script>


</body>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>

</html>

 



