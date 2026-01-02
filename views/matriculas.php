<?php include '../includes/header.php'; ?>

<main class="container">
    <h2>Cadastro de Matrículas</h2>
    <div class="matricula-cadastro">
        <form action="../actions/cadastrar_matricula.php" method="POST">
            <input type="hidden" name="id" value="<?php echo isset($_GET['id_matricula']) ? $_GET['id_matricula'] : ''; ?>">

            <label for="nome">Nome do Aluno:</label>
            <select name="nome" id="nome" required>
                <option value="">Selecione um aluno</option>
                <?php
                include "../config/conexao.php";
                try {
                    $stmt = $pdo->query("SELECT id, nome FROM alunos ORDER BY nome ASC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $selected = (isset($_GET['nome_aluno']) && $_GET['nome_aluno'] == $row['nome']) ? 'selected' : '';
                        echo "<option value='" . $row['id'] . "' $selected>" . $row['nome'] . "</option>";
                    }
                } catch (PDOException $e) {
                    echo "<option value=''>Erro ao carregar</option>";
                }
                ?>
            </select>

            <label for="disciplina">Disciplina:</label>
            <select name="disciplina" id="disciplina" required>
                <option value="">Selecione uma disciplina</option>
                <?php
                try {
                    $stmt = $pdo->query("SELECT id, nome FROM disciplinas ORDER BY nome ASC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        // Nota: A lógica original comparava string com string. Ideal seria ID com ID.
                        // Mantivemos a lógica visual, mas o value é o ID.
                        $selected = (isset($_GET['disciplina']) && $_GET['disciplina'] == $row['nome']) ? 'selected' : '';
                        echo "<option value='" . $row['id'] . "' $selected>" . $row['nome'] . "</option>";
                    }
                } catch (PDOException $e) {
                    echo "<option value=''>Erro ao carregar</option>";
                }
                ?>
            </select>

            <button type="submit"><?php echo isset($_GET['id_matricula']) ? 'Atualizar' : 'Cadastrar'; ?></button>
            <?php if(isset($_GET['id_matricula'])): ?>
                <a href="matriculas.php"><button type="button" style="background-color: #666;">Cancelar</button></a>
            <?php endif; ?>
        </form>
    </div>

    <h2>Consulta de Matrículas</h2>
    <div class="matricula-consulta">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nome do Aluno</th>
                    <th>Disciplina</th>
                    <th>Ações</th>
                </tr>
            </thead>
            <tbody>
                <?php
                try {
                    $sql = "SELECT m.id, a.nome AS nome_aluno, d.nome AS nome_disciplina 
                            FROM matriculas m
                            JOIN alunos a ON m.id_aluno = a.id
                            JOIN disciplinas d ON m.id_disciplina = d.id
                            ORDER BY m.id ASC";
                    $stmt = $pdo->query($sql);

                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<tr>";
                        echo "<td>" . $row['id'] . "</td>";
                        echo "<td>" . $row['nome_aluno'] . "</td>";
                        echo "<td>" . $row['nome_disciplina'] . "</td>";
                        echo "<td>";
                        // Passando nomes pela URL para preencher os selects (modo simples)
                        echo "<a href='matriculas.php?id_matricula=" . $row['id'] . "&nome_aluno=" . urlencode($row['nome_aluno']) . "&disciplina=" . urlencode($row['nome_disciplina']) . "&edit=2'><button>Editar</button></a> ";
                        echo "<a href='../actions/excluir_matricula.php?id=" . $row['id'] . "' onclick=\"return confirm('Deseja realmente excluir esta matrícula?')\"><button>Excluir</button></a>";
                        echo "</td>";
                        echo "</tr>";
                    }
                } catch (PDOException $e) {
                    echo "<tr><td colspan='4'>Erro na consulta: " . $e->getMessage() . "</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>
</main>

<?php
if (isset($_GET['error'])) {
    $errorType = $_GET['error'];
    if ($errorType == "foreign_key") {
        echo "<script>alert('Não é possível excluir esta matrícula.');</script>";
    } else {
        echo "<script>alert('Ocorreu um erro ao excluir a matrícula.');</script>";
    }
}
?>

<?php include '../includes/footer.php'; ?>