<?php
$title = 'Painel';
ob_start();
?>
<h2>Painel de Atendimento</h2>
<div class="dashboard-grid">
    <a href="/patients/create" class="card">Cadastrar Paciente</a>
    <a href="/patients" class="card">Listar Pacientes</a>
    <a href="/diets" class="card">Gerenciar Dietas</a>
    <a href="/evolutions" class="card">Evoluções</a>
    <a href="/receipts" class="card">Recibos</a>
    <?php if (\App\Core\Auth::isAdmin()): ?>
        <a href="/admin/users" class="card">Administração de Usuários</a>
    <?php endif; ?>
</div>
<?php
$content = ob_get_clean();
require __DIR__ . '/layouts/main.php';
