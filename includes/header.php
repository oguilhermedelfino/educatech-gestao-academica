<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Educatech - Página inicial</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header class='header'>
        <div class='header-content'>
            <div class='header-left'>
                <img src="../assets/img/logo.png" alt="EducaTech" class="logo">
                <div class="title">EducaTech</div>
            </div>

            <div class='header-middle'>
                <div class="header-middle-top">
                    <h2>Plataforma Digital</h2>
                    <h1>Controle de Alunos</h1>
                </div>
                <div class="header-middle-bottom">
                    <nav class="nav">
                        <?php if (isset($_SESSION['usuario'])): ?>
                            <div class="user-menu">
                                <ul>
                                    <li><a href="alunos.php"><button>Alunos</button></a></li>
                                    <li><a href="disciplinas.php"><button>Disciplinas</button></a></li>
                                    <li><a href="matriculas.php"><button>Matrículas</button></a></li>
                                    <li><a href="consulta_aluno.php"><button>Por Aluno</button></a></li>
                                    <li><a href="consulta_disciplina.php"><button>Por Disciplina</button></a></li>
                                    <li><a href="../actions/logout.php"><button class="btn-logout">Sair</button></a></li>
                                </ul>
                            </div>
                        <?php else: ?>
                            <form action="../actions/login.php" method="POST" class="login-form">
                                <input type="email" name="email" placeholder="E-mail" required>
                                <input type="password" name="senha" placeholder="Senha" required>
                                <button type="submit">Login</button>
                            </form>  
                        <?php endif; ?>
                    </nav>
                </div>
            </div>

            <div class='header-right'>
                <img src="../assets/img/senai.png" alt="SENAI" class="senai-logo">
            </div>
        </div>
    </header>
    
    <?php if(isset($_SESSION['erro_login'])): ?>
        <div style="background-color: #ffcccc; color: red; text-align: center; padding: 10px;">
            <?php echo $_SESSION['erro_login']; unset($_SESSION['erro_login']); ?>
        </div>
    <?php endif; ?>