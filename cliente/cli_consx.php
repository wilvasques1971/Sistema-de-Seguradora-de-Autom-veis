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
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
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

        .lista-clientes{
            position:relative;
            z-index:1;
            max-width:760px;
            margin:0 auto;
            padding:0 1rem 3rem;
        }

        .cartao-cliente{
            background:#fff;
            border-radius:12px;
            border:1px solid rgba(19,39,67,.08);
            box-shadow:0 12px 26px -16px rgba(19,39,67,.28);
            padding:1.25rem 1.5rem;
            margin-bottom:1.1rem;
            position:relative;
        }

        .cartao-cliente .codigo-eyebrow{
            font-size:.7rem;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:var(--selo-ambar);
            font-weight:600;
            margin-bottom:.15rem;
        }

        .cartao-cliente .codigo-valor{
            font-family:'Fraunces', serif;
            font-weight:600;
            font-size:1.15rem;
            color:var(--azul-marinho);
            margin-bottom:.75rem;
            padding-bottom:.6rem;
            border-bottom:1px dashed rgba(19,39,67,.15);
        }

        .linha-dado{
            display:flex;
            gap:.5rem;
            font-size:.9rem;
            padding:.15rem 0;
        }

        .linha-dado .rotulo{
            min-width:100px;
            font-weight:600;
            color:var(--cinza-chapa);
        }

        .linha-dado .valor{
            color:var(--azul-marinho);
        }

        .linha-dado i{
            width:18px;
            color:var(--azul-aco);
        }

        .botao-voltar{
            position:relative;
            z-index:1;
            display:flex;
            justify-content:center;
            padding-bottom:2.5rem;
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
        <div class="selo"><i class="bi bi-people-fill"></i></div>
        <h1 class="titulo-sistema">Consulta por Código de Cliente</h1>
        <p class="subtitulo-sistema">Relação completa dos clientes cadastrados na base.</p>
    </div>

    <div class="lista-clientes">
    <?php
         $result_cliente ="SELECT * FROM CLIENTE";
        $resultado = mysqli_query($conn,$result_cliente);
        while($row_cliente = mysqli_fetch_assoc($resultado)){
            echo "<div class='cartao-cliente'>";
            echo "<div class='codigo-eyebrow'>Código</div>";
            echo "<div class='codigo-valor'>".$row_cliente['COD']."</div>";
            echo "<div class='linha-dado'><i class='bi bi-person'></i><span class='rotulo'>Nome</span><span class='valor'>".$row_cliente['NOME']."</span></div>";
            echo "<div class='linha-dado'><i class='bi bi-card-text'></i><span class='rotulo'>RG</span><span class='valor'>".$row_cliente['RG']."</span></div>";
            echo "<div class='linha-dado'><i class='bi bi-file-earmark-text'></i><span class='rotulo'>CPF</span><span class='valor'>".$row_cliente['CPF']."</span></div>";
            echo "<div class='linha-dado'><i class='bi bi-telephone'></i><span class='rotulo'>Telefone</span><span class='valor'>".$row_cliente['TELEFONE']."</span></div>";
            echo "</div>";
         }
    ?>
    </div>

    <div class="botao-voltar">
        <a href="../index.html" class="link-voltar">
            <img src="../img/voltar.png" alt="">
            Voltar
        </a>
    </div>

</body>
</html>