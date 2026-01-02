<?php
include "../config/conexao.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST['id'];
    $id_aluno = $_POST['nome'];
    $id_disciplina = $_POST['disciplina'];

    try {
        if (empty($id)) { 
            $stmt = $pdo->prepare("INSERT INTO matriculas (id_aluno, id_disciplina) VALUES (?, ?)");
            $stmt->execute([$id_aluno, $id_disciplina]);
        } else { 
            $stmt = $pdo->prepare("UPDATE matriculas SET id_aluno = ?, id_disciplina = ? WHERE id = ?");
            $stmt->execute([$id_aluno, $id_disciplina, $id]);
        }

        header("Location: ../views/matriculas.php");
        exit();

    } catch (PDOException $e) {
        echo "Erro ao cadastrar/atualizar matrícula: " . $e->getMessage();
    }
}
?>