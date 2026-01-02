<?php
include "../config/conexao.php";

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    try {
        $stmt = $pdo->prepare("DELETE FROM matriculas WHERE id = ?");
        $stmt->execute([$id]);

        header("Location: ../views/matriculas.php");
        exit();

    } catch (PDOException $e) {
        if ($e->getCode() == '23503') {
            $errorType = "foreign_key";
        } else {
            $errorType = "generic";
            error_log("Erro ao excluir matrícula: " . $e->getMessage());
        }

        header("Location: ../views/matriculas.php?error=" . $errorType);
        exit();
    }
}
?>