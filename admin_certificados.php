<?php

session_start();

require_once 'config/conexao.php';

if(!isset($_SESSION['usuario_id'])){
    header("Location: login.php");
    exit;
}

if($_SESSION['tipo'] != 'admin'){
    die("Acesso negado.");
}

$sql = "
SELECT
    atividades.*,
    usuarios.nome
FROM atividades
INNER JOIN usuarios
ON atividades.usuario_id = usuarios.id
ORDER BY curso, turma
";

$stmt = $pdo->query($sql);

$atividades = $stmt->fetchAll(PDO::FETCH_ASSOC);

?>

<!DOCTYPE html>
<html lang="pt-br">

<head>

    <meta charset="UTF-8">

    <title>Admin - Certificados</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
        }

        body{

            min-height:100vh;

            background-image:url('fundo_clean.png');

            background-size:cover;

            background-position:center;

            background-repeat:no-repeat;

            background-attachment:fixed;

            font-family:'Segoe UI', sans-serif;

            padding:40px;
        }

        .card-principal{

            background:rgba(255,255,255,0.92);

            backdrop-filter:blur(12px);

            border-radius:24px;

            padding:30px;

            box-shadow:
                0 15px 40px rgba(0,0,0,.15);
        }

        .titulo{

            color:#08255c;

            font-weight:700;

            margin-bottom:25px;
        }

        .table{

            background:white;

            border-radius:15px;

            overflow:hidden;
        }

        .table thead{

            background:#08255c;

            color:white;
        }

        .table thead th{

            border:none;
        }

        .table tbody tr:hover{

            background:#f2f6ff;
        }

        .btn-voltar{

            background:#08255c;

            border:none;

            border-radius:12px;

            padding:10px 20px;

            color:white;

            text-decoration:none;

            display:inline-block;

            margin-bottom:20px;
        }

        .btn-voltar:hover{

            background:#06193f;

            color:white;
        }

        .table a{

            text-decoration:none;

            font-weight:600;
        }

        .table a:hover{

            text-decoration:underline;
        }

    </style>

</head>

<body>

<div class="container">

    <div class="card-principal">

        <a href="index.php" class="btn-voltar">
            ← Voltar
        </a>

        <h2 class="titulo">
            Certificados Enviados
        </h2>

        <div class="table-responsive">

            <table class="table table-bordered table-striped align-middle">

                <thead>

                    <tr>
                        <th>Aluno</th>
                        <th>Curso</th>
                        <th>Turma</th>
                        <th>Título</th>
                        <th>Descrição</th>
                        <th>Link</th>
                        <th>Arquivo</th>
                    </tr>

                </thead>

                <tbody>

                    <?php foreach($atividades as $atividade): ?>

                    <tr>

                        <td><?= htmlspecialchars($atividade['nome']) ?></td>

                        <td><?= htmlspecialchars($atividade['curso']) ?></td>

                        <td><?= htmlspecialchars($atividade['turma']) ?></td>

                        <td><?= htmlspecialchars($atividade['titulo']) ?></td>

                        <td><?= htmlspecialchars($atividade['descricao']) ?></td>

                        <td>
                            <a href="<?= htmlspecialchars($atividade['link_atividade']) ?>" target="_blank">
                                Abrir
                            </a>
                        </td>

                        <td>
                            <a href="uploads/<?= htmlspecialchars($atividade['arquivo']) ?>" target="_blank">
                                Ver Arquivo
                            </a>
                        </td>

                    </tr>

                    <?php endforeach; ?>

                </tbody>

            </table>

        </div>

    </div>

</div>

</body>
</html>