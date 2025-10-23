<?php require 'config.php'; ?>
<!DOCTYPE html>
<html lang="pl">
<head>
    <meta charset="UTF-8">
    <title>Forum Wędkarskie</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <header>
        <h1>Forum Wędkarskie</h1>
        <?php if(isset($_SESSION['login'])): ?>
            <nav>
                Witaj, <b><?php echo htmlspecialchars($_SESSION['login']); ?></b>!
                <a href="nowy.php" class="btn">Nowy wątek</a>
                <a href="?wyloguj">Wyloguj</a>
            </nav>
        <?php else: ?>
            <nav>
                <a href="login.php">Zaloguj</a>
                <a href="register.php">Zarejestruj</a>
            </nav>
        <?php endif; ?>
    </header>

    <main>
        <?php if(isset($_GET['wyloguj'])) { session_destroy(); header("Location: index.php"); exit; } ?>

        <h2>Wątki</h2>
        <?php
        $wynik = mysqli_query($conn, "SELECT * FROM watki ORDER BY data DESC");
        if(mysqli_num_rows($wynik) == 0) {
            echo "<p class='message'>Brak wątków. <a href='nowy.php'>Utwórz pierwszy!</a></p>";
        }
        while($w = mysqli_fetch_array($wynik)) {
            echo '<div class="watek">
                <h3><a href="watek.php?id='.$w['id'].'">'.htmlspecialchars($w['tytul']).'</a></h3>
                <small>'.$w['autor'].' | '.$w['data'].'</small>
            </div>';
        }
        ?>
    </main>
</div>
</body>
</html>