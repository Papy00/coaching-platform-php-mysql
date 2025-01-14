<?php
// reset_password.php
include('includes/db.php'); // Connessione al database

if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Verifica se il token è valido
    $stmt = $pdo->prepare("SELECT * FROM utenti WHERE reset_token = ? AND reset_token_expiry > NOW()");
    $stmt->execute([$token]);
    $user = $stmt->fetch();

    if ($user) {
        if ($_SERVER['REQUEST_METHOD'] == 'POST') {
            $new_password = $_POST['new_password'];

            // Aggiorna la password nel database
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("UPDATE utenti SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE reset_token = ?");
            $stmt->execute([$hashed_password, $token]);

            echo "La tua password è stata reimpostata con successo.";
        }
    } else {
        echo "Token non valido o scaduto.";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reimposta Password</title>
    <link rel="stylesheet" href="css/csslogin.css">
</head>
<body>

    <form action="reset_password.php?token=<?php echo $_GET['token']; ?>" method="POST">
        <h2>Reimposta la tua password</h2>
        <input type="password" name="new_password" required placeholder="Nuova Password">
        <button type="submit">Reimposta Password</button>
    </form>

</body>
</html>
