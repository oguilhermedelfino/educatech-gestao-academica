<?php
include "../config/conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM disciplinas WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: ../views/disciplinas.php");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() == '23503') {
            $errorType = "foreign_key";
        } else {
            $errorType = "generic";
            error_log("Erro ao excluir disciplina: " . $e->getMessage());
        }

        header("Location: ../views/disciplinas.php?error=" . $errorType);
        exit();
    }
}
?>