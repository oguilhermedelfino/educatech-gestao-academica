<?php
include "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];
    $email = $_POST['email'];
    $senha = $_POST['senha'];

    try {
        if (empty($id)) { 
            $stmt = $pdo->prepare("INSERT INTO alunos (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $senha]);
        } else { 
            if (!empty($senha)) {
                $stmt = $pdo->prepare("UPDATE alunos SET nome = ?, email = ?, senha = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $senha, $id]);
            } else {
                $stmt = $pdo->prepare("UPDATE alunos SET nome = ?, email = ? WHERE id = ?");
                $stmt->execute([$nome, $email, $id]);
            }
        }

        header("Location: ../views/alunos.php");
        exit();

    } catch (PDOException $e) {
        echo "Erro ao cadastrar/atualizar aluno: " . $e->getMessage();
    }
}
?>