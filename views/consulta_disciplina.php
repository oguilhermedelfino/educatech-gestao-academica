<?php include '../includes/header.php'; ?>
<?php include "../config/conexao.php"; ?>

<main class="container">
    <h2>Consulta de Alunos por Disciplina</h2>

    <div class="disciplina-cadastro">
        <form method="GET" action="consulta_disciplina.php">
            <label for="id_disciplina">Selecione a Disciplina para ver a turma:</label>
            
            <div style="display: flex; gap: 10px; align-items: flex-end;">
                <select name="id_disciplina" id="id_disciplina" style="flex: 1; margin-bottom: 0;">
                    <option value="">Selecione...</option>
                    <?php
                    try {
                        $stmt = $pdo->query("SELECT id, nome FROM disciplinas ORDER BY nome");
                        while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                            $selected = (isset($_GET['id_disciplina']) && $_GET['id_disciplina'] == $row['id']) ? 'selected' : '';
                            echo "<option value='{$row['id']}' $selected>{$row['nome']}</option>";
                        }
                    } catch (PDOException $e) {
                        echo "<option>Erro ao carregar disciplinas</option>";
                    }
                    ?>
                </select>
                <button type="submit" style="margin-top: 0; width: auto; padding: 10px 20px;">Pesquisar</button>
            </div>
        </form>
    </div>

    <?php if (isset($_GET['id_disciplina']) && !empty($_GET['id_disciplina'])): ?>
        <div class="consulta-resultado">
            <?php
            $id_disciplina = $_GET['id_disciplina'];
            
            $stmtDisc = $pdo->prepare("SELECT nome FROM disciplinas WHERE id = ?");
            $stmtDisc->execute([$id_disciplina]);
            $nomeDisciplina = $stmtDisc->fetchColumn();

            $sql = "SELECT a.nome, a.email, a.id 
                    FROM matriculas m 
                    JOIN alunos a ON m.id_aluno = a.id 
                    WHERE m.id_disciplina = ?
                    ORDER BY a.nome";
            
            $stmt = $pdo->prepare($sql);
            $stmt->execute([$id_disciplina]);
            $alunos = $stmt->fetchAll(PDO::FETCH_ASSOC);

            if ($nomeDisciplina):
            ?>
                <h3 style="margin-top: 30px; color: var(--primary-color);">
                    Turma de: <span style="color: #333;"><?php echo $nomeDisciplina; ?></span>
                </h3>

                <?php if (count($alunos) > 0): ?>
                    <table>
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nome do Aluno</th>
                                <th>E-mail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($alunos as $a): ?>
                                <tr>
                                    <td><?php echo $a['id']; ?></td>
                                    <td><?php echo $a['nome']; ?></td>
                                    <td><?php echo $a['email']; ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php else: ?>
                    <p style="margin-top: 20px; padding: 15px; background: #fff; border-left: 4px solid #ff9800;">
                        Não há alunos matriculados nesta disciplina.
                    </p>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</main>

<?php include '../includes/footer.php'; ?>