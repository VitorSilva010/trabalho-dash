<!DOCTYPE html>
<html lang="pt-br">
<link rel="stylesheet" href="dash.css">
<body>
    <div class="login-container">

    <div class="login-card">

            <div class="login-header">
                <i class="fa-solid fa-newspaper logo-icon"></i>
                <h2>Painel do Blog</h2>
            </div>
    <form action="valida_login.php" method="POST">
        
        <div class="form-group">
            <input type="email" name="email" placeholder="E-mail" required>
        </div>

        <div class="form-group">
            <input type="password" name="senha" placeholder="Senha" required>
        </div>

        <button type="submit" class="btn-login">Acessar Painel</button>
    </form>
</div>
    </div>
</body>