<?php
include "../config/conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM alunos WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: ../views/alunos.php");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() == '23503') {
            $errorType = "foreign_key";
        } else {
            $errorType = "generic";
            error_log("Erro ao excluir aluno: " . $e->getMessage());
        }

        header("Location: ../views/alunos.php?error=" . $errorType);
        exit();
    }
}
?>