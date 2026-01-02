<?php
include "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $nome = $_POST['nome'];

    try {
        if (empty($id)) { 
            $stmt = $pdo->prepare("INSERT INTO disciplinas (nome) VALUES (?)");
            $stmt->execute([$nome]);
        } else { 
            $stmt = $pdo->prepare("UPDATE disciplinas SET nome = ? WHERE id = ?");
            $stmt->execute([$nome, $id]);
        }

        header("Location: ../views/disciplinas.php");
        exit();

    } catch (PDOException $e) {
        echo "Erro ao cadastrar/atualizar Disciplina: " . $e->getMessage();
    }
}
?>