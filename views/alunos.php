<?php include '../includes/header.php'; ?>

<main class="container">
    <h2>Cadastro de Alunos</h2>
    <div class="aluno-cadastro">
        <form action="../actions/cadastrar_aluno.php" method="POST">
            <input type="hidden" name="id" value="<?php echo isset($_GET['id_aluno']) ? $_GET['id_aluno'] : ''; ?>">

            <label for="nome">Nome:</label>
            <input type="text" name="nome" id="nome" placeholder="Nome" value="<?php echo isset($_GET['nome_aluno']) ? $_GET['nome_aluno'] : ''; ?>" required>

            <label for="email">E-mail:</label>
            <input type="email" name="email" id="email" placeholder="E-mail" value="<?php echo isset($_GET['email_aluno']) ? $_GET['email_aluno'] : ''; ?>" required>

            <label for="senha">Senha:</label>
            <?php
            include "../config/conexao.php";
            $senha_atual = '';
            
            if (isset($_GET['edit']) && $_GET['edit'] == 2 && isset($_GET['id_aluno'])) {
                try {
                    $stmt = $pdo->prepare("SELECT senha FROM alunos WHERE id = ?");
                    $stmt->execute([$_GET['id_aluno']]);
                    $res = $stmt->fetch();
                    if ($res) {
                        $senha_atual = $res['senha']; 
                    }
                } catch (PDOException $e) {
                    // Silencioso
                }
            }
            ?>
            <input type="password" name="senha" id="senha" placeholder="Senha (Deixe vazio para manter)" <?php echo !isset($_GET['id_aluno']) ? 'required' : ''; ?>>

            <?php if (isset($_GET['edit']) && $_GET['edit'] == 1) { ?>
                <input type="hidden" name="edit" value="1">
            <?php } ?>
            <button type="submit"><?php echo isset($_GET['id_aluno']) ? 'Atualizar' : 'Cadastrar'; ?></button>
            <?php if(isset($_GET['id_aluno'])): ?>
                <a href="alunos.php"><button type="button" style="background-color: #666;">Cancelar</button></a>
            <?php endif; ?>
        </form>
    </div>

    <?php if (isset($_SESSION['usuario'])): ?>
        <h2>Consulta de Alunos</h2>
        <div class="aluno-consulta">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nome</th>
                        <th>E-mail</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT * FROM alunos ORDER BY id ASC");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            echo "<tr>";
                            echo "<td>" . $row['id'] . "</td>";
                            echo "<td>" . $row['nome'] . "</td>";
                            echo "<td>" . $row['email'] . "</td>";
                            echo "<td>";
                            echo "<a href='alunos.php?id_aluno=" . $row['id'] . "&nome_aluno=" . urlencode($row['nome']) . "&email_aluno=" . urlencode($row['email']) . "&edit=2'><button>Editar</button></a> ";
                            echo "<a href='../actions/excluir_aluno.php?id=" . $row['id'] . "' onclick=\"return confirm('Deseja realmente excluir este aluno?')\"><button>Excluir</button></a>";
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
    <?php endif; ?>
</main>

<?php
if (isset($_GET['error'])) {
    $errorType = $_GET['error'];
    if ($errorType == "foreign_key") {
        echo "<script>alert('Não é possível excluir este aluno, pois ele possui matrículas cadastradas.');</script>";
    } else if ($errorType == "generic") {
        echo "<script>alert('Ocorreu um erro ao excluir o aluno.');</script>";
    }
}
?>

<?php include '../includes/footer.php'; ?>