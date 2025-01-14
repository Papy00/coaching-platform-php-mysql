<?php
// Inizio della sessione, se non già avviata
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Coaching Platform</title>
    <!-- Link al file CSS -->
    <link rel="stylesheet" href="style.css">
    <!-- Link al file JS (opzionale) -->
    <script src="script.js" defer></script>
</head>
<body>

<!-- Barra di navigazione -->
<header>
    <nav>
        <div class="container">
            <a href="index.php" class="logo">Coaching Platform</a>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">Chi Siamo</a></li>
                <li><a href="search.php">Cerca Coach</a></li>

                <?php if (isset($_SESSION['user_id'])): ?>
                    <!-- Se l'utente è loggato -->
                    <li><a href="profile.php">Il mio Profilo</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <!-- Se l'utente non è loggato -->
                    <li><a href="login.php">Login</a></li>
                    <li><a href="register.php">Registrati</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>
</header>

</body>
</html>
