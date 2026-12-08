<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedixNutri - <?= $title ?? 'Painel' ?></title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <header class="header">
        <h1>MedixNutri</h1>
        <nav>
            <span>Olá, <?= htmlspecialchars($user['full_name'] ?? '') ?></span>
            <a href="/dashboard">Painel</a>
            <a href="/patients">Pacientes</a>
            <a href="/diets">Dietas</a>
            <a href="/evolutions">Evoluções</a>
            <a href="/receipts">Recibos</a>
            <?php if (\App\Core\Auth::isAdmin()): ?>
                <a href="/admin/users">Usuários</a>
            <?php endif; ?>
            <a href="/logout">Sair</a>
        </nav>
    </header>
    <main class="container">
        <?= $content ?? '' ?>
    </main>
</body>
</html>
