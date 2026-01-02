<?php include '../includes/header.php'; ?>
<?php include "../config/conexao.php"; ?>

<main class="container">
    <h2>Consulta de Matrículas por Aluno</h2>

    <div class="aluno-cadastro">
        <form method="GET" action="consulta_aluno.php">
            <label for="id_aluno">Selecione o Aluno para ver o histórico:</label>
            
            <div style="display: flex; gap: 10px; align-items: flex-end;">
                <select name="id_aluno" id="id_aluno" style="flex: 1; margin-bottom: 0;"> 
                    <option value="">Selecione...</option>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT id, nome FROM alunos ORDER BY nome");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = (isset($_GET['id_aluno']) && $_GET['id_aluno'] == $row['id']) ? 'selected' : '';
                            echo "<option value='{$row['id']}' $selected>{$row['nome']}</option>";
                        }
                    } catch (PDOException $e) {
                        echo "<option>Erro ao carregar alunos</option>";
                    }
                    ?>
                </select>
                <button type="submit" style="margin-top: 0; width: auto; padding: 10px 20px;">Pesquisar</button>
            </div>
        </form>
    </div>

    <?php if (isset($_GET['id_aluno']) && !empty($_GET['id_aluno'])): ?>
        <div class="consulta-resultado">
            <?php
            $id_aluno = $_GET['id_aluno'];
            
            $stmtAluno = $pdo->prepare("SELECT nome FROM alunos WHERE id = ?");
            $stmtAluno->execute([$id_aluno]);
            $nomeAluno = $stmtAluno->fetchColumn();

            $sql = "SELECT d.nome, d.id 
                    FROM matriculas m 
                    JOIN disciplinas d ON m.id_disciplina = d.id 
                    WHERE m.id_aluno = ?
                    ORDER BY d.nome";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_aluno]);
            $disciplinas = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($nomeAluno):
            ?>
                <h3 style="margin-top: 30px; color: var(--primary-color);">
                    Disciplinas cursadas por: <span style="color: #333;"><?php echo $nomeAluno; ?></span>
                </h3>

                <?php if (count($disciplinas) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Disciplina</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($disciplinas as $d): ?>
                                <tr>
                                    <td><?php echo $d['id']; ?></td>
                                    <td><?php echo $d['nome']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="margin-top: 20px; padding: 15px; background: #fff; border-left: 4px solid #ff9800;">
                        Este aluno não está matriculado em nenhuma disciplina no momento.
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>