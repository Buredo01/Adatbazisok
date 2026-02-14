<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet"  href="../css/alap.css">
    <title>Bejelentkezés</title>
</head>
<body>
<main>
<h1>Regisztráció</h1>
    <form class="login" method="POST" action="../php/regist.php">
        <label for="new-name">Név:</label>
        <input type="text" id="new-name" name="new-name" required>
        <br>
        <label for="new-user-name">Felhasználónév:</label>
        <input type="text" id="new-user-name" name="new-user-name" required>
        <br>
        <label for="new-password">Jelszó:</label>
        <input type="password" id="new-password" name="new-password" required>
        <br>
        <label for="new-password-again">Jelszó újra:</label>
        <input type="password" id="new-password-again" name="new-password-again" required>
        <br>
        <label for="new-email">E-mail cím:</label>
        <input type="email" id="new-email" name="new-email" required>
        <br>
        <label for="new-email-again">E-mail cím újra:</label>
        <input type="email" id="new-email-again" name="new-email-again" required>
        <br>
        <input type="submit" name="regist" value="Regisztráció">
    </form>
</main>
</body>
</html>
