<?php
session_start();
include_once("../conexao.php");
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@500;600;700&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Seguradora Senac</title>
    <style>
        :root{
            --azul-marinho:#132743;
            --azul-aco:#2C4A6E;
            --cinza-chapa:#5B6B7C;
            --pergaminho:#F5F2EC;
            --selo-ambar:#C08A2E;
            --verde-sinal:#2F6F52;
            --vermelho-alerta:#A6403A;
        }

        *{box-sizing:border-box;}

        body{
            background-color:var(--pergaminho);
            background-image:
                radial-gradient(circle at 12% 8%, rgba(19,39,67,0.05) 0, transparent 45%),
                radial-gradient(circle at 92% 92%, rgba(192,138,46,0.07) 0, transparent 40%);
            font-family:'Inter', sans-serif;
            color:var(--azul-marinho);
            min-height:100vh;
        }

        .marca-agua{
            position:fixed;
            inset:0;
            pointer-events:none;
            background-image:
                repeating-linear-gradient(135deg, rgba(19,39,67,0.02) 0 2px, transparent 2px 34px);
            z-index:0;
        }

        .faixa-topo{
            background:linear-gradient(90deg, var(--azul-marinho), var(--azul-aco));
            color:#fff;
            padding:.55rem 0;
            font-size:.78rem;
            letter-spacing:.14em;
            text-transform:uppercase;
            text-align:center;
            position:relative;
            z-index:1;
        }

        .cabecalho{
            position:relative;
            z-index:1;
            padding:2.5rem 1rem 1.25rem;
            text-align:center;
        }

        .selo{
            width:64px;
            height:64px;
            border-radius:50%;
            background:radial-gradient(circle at 35% 30%, #fff, var(--pergaminho) 60%);
            border:3px solid var(--selo-ambar);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto .9rem;
            box-shadow:0 6px 16px rgba(19,39,67,.15);
        }

        .selo i{
            font-size:1.7rem;
            color:var(--azul-marinho);
        }

        .titulo-sistema{
            font-family:'Fraunces', serif;
            font-weight:600;
            font-size:1.9rem;
            margin-bottom:.25rem;
        }

        .subtitulo-sistema{
            color:var(--cinza-chapa);
            font-size:.95rem;
        }

        .painel-resultado{
            position:relative;
            z-index:1;
            max-width:760px;
            margin:0 auto;
            padding:0 1rem;
        }

        .cartao-cliente{
            background:#fff;
            border-radius:12px;
            border:1px solid rgba(19,39,67,.08);
            box-shadow:0 12px 26px -16px rgba(19,39,67,.28);
            padding:1.5rem 1.75rem;
        }

        .cartao-cliente .codigo-eyebrow{
            font-size:.72rem;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:var(--selo-ambar);
            font-weight:600;
            margin-bottom:1rem;
        }

        .tabela-cliente{
            margin-bottom:0;
        }

        .tabela-cliente thead th{
            font-family:'Inter', sans-serif;
            font-size:.72rem;
            letter-spacing:.1em;
            text-transform:uppercase;
            color:#fff;
            background:var(--azul-marinho);
            border:none;
            padding:.7rem .6rem;
        }

        .tabela-cliente tbody td{
            font-size:.92rem;
            color:var(--azul-marinho);
            padding:.75rem .6rem;
            border-bottom:1px dashed rgba(19,39,67,.12);
            vertical-align:middle;
        }

        .cartao-erro{
            background:#fff;
            border-radius:12px;
            border:1px solid rgba(166,64,58,.25);
            box-shadow:0 12px 26px -16px rgba(19,39,67,.28);
            padding:2rem 1.5rem;
            text-align:center;
        }

        .cartao-erro i{
            font-size:2rem;
            color:var(--vermelho-alerta);
            margin-bottom:.75rem;
            display:block;
        }

        .cartao-erro .mensagem-erro{
            font-family:'Fraunces', serif;
            font-weight:600;
            font-size:1.2rem;
            color:var(--vermelho-alerta);
        }

        .botao-voltar{
            position:relative;
            z-index:1;
            display:flex;
            justify-content:center;
            align-items:center;
            height:20vh;
        }

        .link-voltar{
            display:inline-flex;
            align-items:center;
            gap:.5rem;
            background:#fff;
            border:1px solid rgba(19,39,67,.12);
            border-radius:8px;
            padding:.5rem 1rem;
            font-size:.85rem;
            font-weight:600;
            color:var(--azul-marinho);
            text-decoration:none;
            box-shadow:0 8px 18px -12px rgba(19,39,67,.3);
            transition:transform .15s ease, filter .15s ease;
        }

        .link-voltar:hover{
            transform:translateY(-1px);
            color:var(--azul-marinho);
            filter:brightness(1.03);
        }

        .link-voltar img{
            width:18px;
            height:18px;
        }
    </style>
</head>
<body>

    <div class="marca-agua"></div>

    <div class="faixa-topo">Sistema de Consulta &middot; Seguradora</div>

    <div class="cabecalho">
        <div class="selo"><i class="bi bi-person-badge"></i></div>
        <h1 class="titulo-sistema">Consulta por Código de Cliente</h1>
        <p class="subtitulo-sistema">Resultado da busca pelo código informado.</p>
    </div>

    <?php
        $COD = filter_input( INPUT_POST,'COD',FILTER_SANITIZE_NUMBER_INT);
        $result_cliente ="SELECT * FROM CLIENTE WHERE COD=$COD";
        $resultado = mysqli_query($conn,$result_cliente);

        if($row_cliente = mysqli_fetch_assoc($resultado)){
     ?>

    <div class="painel-resultado mb-5">
        <div class="cartao-cliente">
            <div class="codigo-eyebrow">Cliente encontrado</div>
            <table class="table tabela-cliente">
            <thead>
                <tr>
                     <th>Código</th>
                     <th>Nome</th>
                     <th>RG</th>
                     <th>CPF</th>
                     <th>Telefone</th>
                 </tr>
            </thead>
            <tbody>
                <tr>
        <td><?php echo $row_cliente['COD']; ?></td>
        <td><?php echo $row_cliente['NOME']; ?></td>
        <td><?php echo $row_cliente['RG']; ?></td>
        <td><?php echo $row_cliente['CPF']; ?></td>
        <td><?php echo $row_cliente['TELEFONE']; ?></td>
        </tr>
            </tbody>
       </table>
        </div>
    </div>
    <?php
         }else{
     ?>
    <div class="painel-resultado mb-5">
        <div class="cartao-erro">
            <i class="bi bi-exclamation-triangle"></i>
            <div class="mensagem-erro"><?php echo "Codigo INVALIDO"; ?></div>
        </div>
    </div>
    <?php
         }
    ?>

    <div class="botao-voltar">
        <a href="cliente.html" class="link-voltar">
            <img src="../img/voltar.png" alt="">
            Voltar
        </a>
    </div>

</body>
</html>


