<?php
require_once 'config/conexao.php';

if(isset($_SESSION['usuario_id'])){
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">

<title>Portal de Atividades</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

<style>

*{
    margin:0;
    padding:0;
    box-sizing:border-box;
}

body{
    min-height:100vh;
    font-family:'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.container-login{
    width:100%;
    height:100vh;

    background:url('banner_ete.png') center center no-repeat;
    background-size:cover;

    display:flex;
    justify-content:flex-end;
    align-items:center;

    padding-right:8%;
}

.login-card{

    width:100%;
    max-width:430px;

    background:rgba(255,255,255,0.97);

    backdrop-filter:blur(10px);

    border-radius:24px;

    padding:45px;

    box-shadow:
    0 15px 40px rgba(0,0,0,.18);

    animation:fade .4s ease;
}

.icon-top{
    width:75px;
    height:75px;

    margin:auto;
    margin-bottom:25px;

    border-radius:20px;

    background:#eef3ff;

    display:flex;
    justify-content:center;
    align-items:center;

    font-size:35px;
    color:#0d6efd;
}

.title{
    text-align:center;
    font-size:38px;
    font-weight:700;
    color:#08255c;
    margin-bottom:8px;
}

.subtitle{
    text-align:center;
    color:#6c757d;
    margin-bottom:30px;
}

.form-label{
    font-weight:600;
}

.form-control{
    height:52px;
    border-radius:12px;
}

.input-group-text{
    border-radius:12px 0 0 12px;
}

.btn-login{
    height:52px;
    border-radius:12px;
    font-weight:600;
    margin-top:10px;
}

.btn-register{
    height:52px;
    border-radius:12px;
    font-weight:600;
    margin-top:15px;
    border:none;
    background:#08255c;
}

.btn-register:hover{
    background:#06193f;
}

@keyframes fade{

    from{
        opacity:0;
        transform:translateY(-15px);
    }

    to{
        opacity:1;
        transform:translateY(0);
    }

}

@media(max-width:992px){

    .container-login{
        justify-content:center;
        padding:20px;
    }

    .login-card{
        max-width:100%;
    }

}

</style>

</head>

<body>

<div class="container-login">

    <div class="login-card">

        <div class="icon-top">
            <i class="bi bi-journal-bookmark-fill"></i>
        </div>

        <h2 class="title">
            Login
        </h2>

        <p class="subtitle">
            Faça login para acessar o Portal de Atividades
        </p>

        <form action="autenticar.php" method="POST">

            <div class="mb-3">

                <label class="form-label">
                    Usuário
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-person"></i>
                    </span>

                    <input
                        type="email"
                        name="email"
                        class="form-control"
                        placeholder="Digite seu e-mail"
                        required>

                </div>

            </div>

            <div class="mb-4">

                <label class="form-label">
                    Senha
                </label>

                <div class="input-group">

                    <span class="input-group-text">
                        <i class="bi bi-lock"></i>
                    </span>

                    <input
                        type="password"
                        name="senha"
                        class="form-control"
                        placeholder="Digite sua senha"
                        required>

                </div>

            </div>

            <button type="submit" class="btn btn-primary w-100 btn-login">
                <i class="bi bi-box-arrow-in-right"></i>
                Entrar
            </button>

        </form>

        <a href="registro.php" class="btn btn-dark w-100 btn-register">
            <i class="bi bi-person-plus-fill"></i>
            Criar Conta
        </a>

        <div class="text-center mt-4">

            <a href="recuperar_senha.php" class="text-decoration-none">
                <i class="bi bi-key-fill"></i>
                Esqueci minha senha
            </a>

        </div>

    </div>

</div>

</body>
</html>