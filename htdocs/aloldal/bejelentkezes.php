<!DOCTYPE html>
<html lang="hu">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/alap.css">
    <title>Bejelentkezés</title>
</head>
<body>
<main>
    <form class="login" action="../php/login.php" method="post">
        <h1>Bejelentkezés</h1>
        <div>
            <label for="username">Felhasználó név:</label>
            <input type="text" name="username" id="username">
        </div>
        <div>
            <label for="password">Jelszó:</label>
            <input type="password" name="password" id="password">
        </div>
        <section>
            <button type="submit" name="login">Bejelenzkezés</button>
            <a href="regisztracio.php">Regisztrálás</a>
        </section>
    </form>
</main>
</body>
</html>