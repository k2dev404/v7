<?php
$login = !empty($_POST['login']) ? htmlspecialchars($_POST['login']) : '';
$password = !empty($_POST['password']) ? htmlspecialchars($_POST['password']) : '';
$remember = !empty($_POST['remember']);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <link rel="stylesheet" type="text/css" href="/k2/admin/assets/css/auth.css">
    <title>K2CMS - Авторизация</title>
</head>
<body>
<div class="auth-page">
    <div class="auth-page-center">
        <div class="auth-page-window">
            <div class="auth-page-title">Авторизация</div>
            <?php
            if (!empty($_POST['login'])) {
                ?>
                <div class="auth-page-error">Указан неправильный логин или пароль</div>
                <?php
            }
            ?>
            <form action="" method="post">
                <input type="hidden" name="action" value="auth">
                <div class="auth-page-field">
                    <div class="auth-page-field-name">Логин</div>
                    <label>
                        <input type="text" name="login" value="<?= $login ?>">
                    </label>
                </div>
                <div class="auth-page-field">
                    <div class="auth-page-field-name">Пароль</div>
                    <label>
                        <input type="password" name="password" value="<?= $password ?>">
                    </label>
                </div>
                <div class="admin-page-remember">
                    <label>
                        <input type="checkbox" name="remember" value="1" <?php
                        if ($remember) {
                            ?> checked=""<?php
                        }
                        ?>>Запомнить на этом компьютере
                    </label>
                </div>
                <div class="auth-page-btn-wrap">
                    <button type="submit" class="btn">Войти</button>
                </div>
            </form>
        </div>
        <div class="copy">&copy; k2cms</div>
    </div>
</div>
</body>
</html>