<?php
// forgot_password.php
include('includes/db.php'); // Assicurati che il file db.php contenga la connessione corretta ($conn)
require 'vendor/autoload.php';  // Aggiungi questo se stai usando Composer per caricare PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$error_message = '';
$success_message = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];

    // Verifica che l'email esista nel database
    $stmt = $conn->prepare("SELECT * FROM utente WHERE email = :email");
    $stmt->bindParam(':email', $email, PDO::PARAM_STR); // Binding con PDO
    $stmt->execute();
    $result = $stmt->fetch(PDO::FETCH_ASSOC); // Usa fetch per ottenere il risultato

    if ($result) {
        // L'email esiste, quindi generiamo il token di recupero
        $token = bin2hex(random_bytes(32)); // Genera un token casuale
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Scadenza del token (1 ora)

        // Salva il token e la sua scadenza nel database
        $update_stmt = $conn->prepare("UPDATE utente SET reset_token = :token, reset_token_expiry = :expiry WHERE email = :email");
        $update_stmt->bindParam(':token', $token);
        $update_stmt->bindParam(':expiry', $expiry);
        $update_stmt->bindParam(':email', $email);
        $update_stmt->execute();

        // Crea il link per il recupero della password
        $reset_link = "http://yourdomain.com/reset_password.php?token=" . $token;

        // Configura PHPMailer per inviare l'email tramite SMTP
        $mail = new PHPMailer(true);
        try {
            // Configurazione SMTP
            $mail->isSMTP();                                 // Imposta il mailer per usare SMTP
            $mail->Host = 'smtp.gmail.com';                   // Imposta l'host del server SMTP (Gmail in questo esempio)
            $mail->SMTPAuth = true;                          // Abilita l'autenticazione SMTP
            $mail->Username = 'papediaw272@gmail.com';        // La tua email (da configurare)
            $mail->Password = 'lbhm pscz lbkd uclv';         // La tua password (o app password se hai 2FA abilitato)
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS; // Usa TLS per la sicurezza
            $mail->Port = 587;                               // La porta per il server SMTP

            // Imposta il mittente e il destinatario
            $mail->setFrom('your-email@gmail.com', 'coaching_platform');
            $mail->addAddress('papediaw272@gmail.com'); // Aggiungi l'indirizzo email dell'utente

            // Contenuti dell'email
            $mail->isHTML(true);                                   // Imposta il formato dell'email su HTML
            $mail->Subject = 'Recupero della Password';            // Oggetto dell'email
            $mail->Body    = "Ciao,<br><br>Clicca sul link seguente per reimpostare la tua password:<br><a href='" . $reset_link . "'>Recupera la tua password</a><br><br>Se non hai richiesto il recupero della password, ignora questa email."; // Corpo dell'email

            // Invia l'email
            $mail->send();
            $success_message = "Un'email con le istruzioni per il recupero della password è stata inviata.";
        } catch (Exception $e) {
            $error_message = "Errore nell'invio dell'email. Riprova più tardi. Dettaglio errore: " . $mail->ErrorInfo;
        }
    } else {
        $error_message = "L'email non è associata a nessun account.";
    }
}
?>

<!-- HTML per la pagina di recupero della password -->
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recupero Password</title>
    <link rel="stylesheet" href="css/style.css"> <!-- Collega il file CSS -->
</head>
<body>

    <div class="container">
        <h2>Recupera la tua Password</h2>

        <!-- Messaggi di successo o errore -->
        <?php if ($error_message): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>

        <?php if ($success_message): ?>
            <div class="success-message"><?php echo $success_message; ?></div>
        <?php endif; ?>

        <!-- Form per l'inserimento dell'email -->
        <form action="forgot_password.php" method="POST">
            <input type="email" name="email" required placeholder="Inserisci la tua email" />
            <button type="submit">Invia email di recupero</button>
        </form>
    </div>

</body>
</html>

