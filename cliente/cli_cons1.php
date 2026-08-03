<?php
session_start();
include_once("../conexao.php")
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
    <title>Tela de Buscar</title>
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
            padding:2.75rem 1rem 1.5rem;
            text-align:center;
        }

        .selo{
            width:74px;
            height:74px;
            border-radius:50%;
            background:radial-gradient(circle at 35% 30%, #fff, var(--pergaminho) 60%);
            border:3px solid var(--selo-ambar);
            display:flex;
            align-items:center;
            justify-content:center;
            margin:0 auto 1rem;
            box-shadow:0 6px 16px rgba(19,39,67,.15);
        }

        .selo i{
            font-size:1.9rem;
            color:var(--azul-marinho);
        }

        .titulo-sistema{
            font-family:'Fraunces', serif;
            font-weight:600;
            font-size:2.1rem;
            margin-bottom:.25rem;
            color:var(--azul-marinho);
        }

        .subtitulo-sistema{
            color:var(--cinza-chapa);
            font-size:.98rem;
            max-width:520px;
            margin:0 auto;
        }

        .imagem-recepcao{
            border-radius:10px;
            border:1px solid rgba(19,39,67,.12);
            box-shadow:0 14px 30px -12px rgba(19,39,67,.35);
        }

        .painel{
            position:relative;
            z-index:1;
            background:#fff;
            border-radius:14px;
            border:1px solid rgba(19,39,67,.08);
            box-shadow:0 18px 40px -20px rgba(19,39,67,.28);
            padding:2rem 1.75rem;
            height:100%;
            display:flex;
            flex-direction:column;
        }

        .painel .rotulo-eyebrow{
            font-size:.72rem;
            letter-spacing:.14em;
            text-transform:uppercase;
            color:var(--selo-ambar);
            font-weight:600;
            margin-bottom:.4rem;
        }

        .painel h2{
            font-family:'Fraunces', serif;
            font-size:1.3rem;
            font-weight:600;
            margin-bottom:.4rem;
        }

        .painel p.descricao{
            color:var(--cinza-chapa);
            font-size:.9rem;
            margin-bottom:1.4rem;
        }

        .painel-icone{
            width:46px;
            height:46px;
            border-radius:10px;
            display:flex;
            align-items:center;
            justify-content:center;
            margin-bottom:1rem;
            font-size:1.25rem;
        }

        .icone-individual{
            background:rgba(44,74,110,.1);
            color:var(--azul-aco);
        }

        .icone-geral{
            background:rgba(47,111,82,.1);
            color:var(--verde-sinal);
        }

        .campo-form label{
            font-size:.82rem;
            font-weight:600;
            color:var(--azul-marinho);
            margin-bottom:.35rem;
            display:block;
        }

        .form-control-custom{
            width:100%;
            padding:.6rem .8rem;
            border:1px solid rgba(19,39,67,.18);
            border-radius:8px;
            font-family:'Inter', sans-serif;
            font-size:.92rem;
            margin-bottom:1rem;
            background:var(--pergaminho);
            color:var(--azul-marinho);
        }

        .form-control-custom:focus{
            outline:none;
            border-color:var(--azul-aco);
            box-shadow:0 0 0 3px rgba(44,74,110,.15);
        }

        .btn-selo{
            margin-top:auto;
            border:none;
            border-radius:8px;
            padding:.65rem 1rem;
            font-weight:600;
            font-size:.9rem;
            letter-spacing:.02em;
            cursor:pointer;
            transition:filter .15s ease, transform .15s ease;
        }

        .btn-selo:hover{
            filter:brightness(1.08);
            transform:translateY(-1px);
        }

        .btn-individual{
            background:var(--azul-aco);
            color:#fff;
        }

        .btn-geral{
            background:var(--verde-sinal);
            color:#fff;
        }

        .rodape-nota{
            position:relative;
            z-index:1;
            text-align:center;
            font-size:.78rem;
            color:var(--cinza-chapa);
            padding:2.5rem 1rem 1.5rem;
        }

        @media (max-width:767px){
            .titulo-sistema{font-size:1.6rem;}
        }
    </style>
</head>
<body>

    <div class="marca-agua"></div>

    <div class="faixa-topo">Sistema de Consulta &middot; Seguradora</div>

    <div class="cabecalho container">
        <div class="selo"><i class="bi bi-shield-check"></i></div>
        <h1 class="titulo-sistema">Consulta de Cliente</h1>
        <p class="subtitulo-sistema">Localize um Cliente pelo código de registro ou veja a relação completa dos Cliente.</p>
    </div>

    <div class="container pb-4">
        <div class="row justify-content-center mb-4">
            <div class="col-lg-8 col-md-10 text-center">
                <img src="../img/recepsenac.jpeg" class="img-fluid imagem-recepcao" alt="Seguradora" width="500">
            </div>
        </div>

        <div class="row justify-content-center g-4">

            <div class="col-md-5">
                <div class="painel">
                    <div class="painel-icone icone-individual"><i class="bi bi-search"></i></div>
                    <span class="rotulo-eyebrow">Busca individual</span>
                    <h2>Consultar por código</h2>
                    <p class="descricao">Informe o código do registro para ver os dados daquele veículo específico.</p>

                    <form action="cli_cons2_pro.php" method="post">
                        <div class="campo-form">
                            <label for="COD">Código</label>
                            <input type="text" name="COD" id="COD" class="form-control-custom" placeholder="Digite o Código">
                        </div>
                        <input type="submit" name="Consultar" value="Consultar" class="btn-selo btn-individual w-100">
                    </form>
                </div>
            </div>

            <div class="col-md-5">
                <div class="painel">
                    <div class="painel-icone icone-geral"><i class="bi bi-collection"></i></div>
                    <span class="rotulo-eyebrow">Busca geral</span>
                    <h2>Consultar todos os Cliente</h2>
                    <p class="descricao">Veja a listagem completa de todos os veículos cadastrados na base.</p>

                    <form action="cli_consx.php" method="post" class="d-flex flex-column flex-grow-1">
                        <input type="submit" name="Consultar" value="Consultar Todos" class="btn-selo btn-geral w-100">
                    </form>
                </div>
            </div>

        </div>
    </div>

    <div class="rodape-nota">Recepção SENAC &middot; Módulo de consulta de Cliente</div>

</body>
</html>