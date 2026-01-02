<?php include '../includes/header.php'; ?>

<main class="container">
    <div style="text-align: center; padding: 50px;">
        <?php if (isset($_SESSION['usuario'])): ?>
            <h2>Bem-vindo ao Sistema EducaTech</h2>
            <p>Selecione uma opção no menu acima para começar.</p>
        <?php else: ?>
            <h2>Bem-vindo</h2>
            <p>Faça login para acessar o sistema.</p>
        <?php endif; ?>
    </div>
</main>

<?php include '../includes/footer.php'; ?>