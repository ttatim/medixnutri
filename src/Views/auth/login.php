<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedixNutri - Login</title>
    <link rel="stylesheet" href="/css/style.css">
</head>
<body>
    <div class="login-container">
        <h1>MedixNutri</h1>
        <h2>Acesso ao Sistema</h2>
        <?php if (\App\Core\Session::has('error')): ?>
            <p class="erro"><?= htmlspecialchars(\App\Core\Session::get('error')) ?></p>
            <?php \App\Core\Session::remove('error'); ?>
        <?php endif; ?>
        <form method="POST" action="/login">
            <input type="text" name="username" placeholder="Usuário" required autofocus>
            <input type="password" name="password" placeholder="Senha" required>
            <button type="submit">Entrar</button>
        </form>
        <p class="hint">Usuário padrão: admin / senha: admin123</p>
    </div>
</body>
</html>
