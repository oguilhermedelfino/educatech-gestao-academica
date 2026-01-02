<?php
session_start();
include "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $senha = $_POST['senha']; 

    try {
        $stmt = $pdo->prepare("SELECT id, senha FROM alunos WHERE email = ?");
        $stmt->execute([$email]);
        
        $usuario = $stmt->fetch();

        if ($usuario && $usuario['senha'] == $senha) {
            $_SESSION['usuario'] = $usuario['id'];
            header("Location: ../views/index.php");
            exit();
        } else {
            $_SESSION['erro_login'] = "E-mail ou Senha inválidos!";
            $_SESSION['email'] = $email;
            header("Location: ../views/index.php");
            exit();
        }

    } catch (PDOException $e) {
        $_SESSION['erro_login'] = "Erro no sistema.";
        error_log($e->getMessage()); 
        header("Location: ../views/index.php");
        exit();
    }
}
?>