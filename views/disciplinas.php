<?php include '../includes/header.php'; ?>

<main class="container">
    <h2>Cadastro de Disciplina</h2>
    <div class="disciplina-cadastro">
        <form action="../actions/cadastrar_disciplina.php" method="POST">
            <input type="hidden" name="id" value="<?php echo isset($_GET['id_disciplina']) ? $_GET['id_disciplina'] : ''; ?>">

            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" placeholder="Nome" value="<?php echo isset($_GET['nome_disciplina']) ? $_GET['nome_disciplina'] : ''; ?>" required>

            <?php include "../config/conexao.php"; ?>

            <button type="submit"><?php echo isset($_GET['id_disciplina']) ? 'Atualizar' : 'Cadastrar'; ?></button>
            <?php if(isset($_GET['id_disciplina'])): ?>
                <a href="disciplinas.php"><button type="button" style="background-color: #666;">Cancelar</button></a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_SESSION['usuario'])): ?>
        <h2>Consulta de Disciplina</h2>
        <div class="disciplina-consulta">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT * FROM disciplinas ORDER BY id ASC");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nome'] . "</td>";
                            echo "<td>";
                            echo "<a href='disciplinas.php?id_disciplina=" . $row['id'] . "&nome_disciplina=" . urlencode($row['nome']) . "&edit=2'><button>Editar</button></a> ";
                            echo "<a href='../actions/excluir_disciplina.php?id=" . $row['id'] . "' onclick=\"return confirm('Deseja realmente excluir esta disciplina?')\"><button>Excluir</button></a>";
                            echo "</td>";
                            echo "</tr>";
                        }
                    } catch (PDOException $e) {
                        echo "<tr><td colspan='3'>Erro na consulta: " . $e->getMessage() . "</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</main>

<?php
if (isset($_GET['error'])) {
    $errorType = $_GET['error'];
    if ($errorType == "foreign_key") {
        echo "<script>alert('Não é possível excluir essa disciplina, pois ela possui matrículas cadastradas.');</script>";
    } else {
        echo "<script>alert('Ocorreu um erro ao excluir a disciplina.');</script>";
    }
}
?>

<?php include '../includes/footer.php'; ?>