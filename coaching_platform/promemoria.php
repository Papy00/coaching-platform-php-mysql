<?php
session_start();
include('includes/db.php'); // Connessione al database
include('includes/functions.php'); // Funzioni di utilità
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Verifica che l'utente sia loggato
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

// Recupera le prenotazioni imminenti
$query = "
    SELECT p.id_prenotazione, u.nome, u.cognome, u.email, p.data_sessione, p.ora_sessione
    FROM prenotazioni p
    JOIN utente u ON p.id_utente = u.id_utente
    WHERE p.data_sessione = CURDATE() + INTERVAL 1 DAY
    AND p.ora_sessione > CURTIME()
    AND p.email_inviata = 0"; 

$stmt = $conn->prepare($query);
$stmt->execute();
$prenotazioni = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Funzione per inviare l'email
function invia_promemoria($prenotazione, $mail, $conn) {
    try {
        $email_utente = $prenotazione['email'];
        $data_sessione = $prenotazione['data_sessione'];
        $ora_sessione = $prenotazione['ora_sessione'];
        $nome_utente = $prenotazione['nome'] . ' ' . $prenotazione['cognome'];

        // Imposta il destinatario dell'email
        $mail->addAddress($email_utente);
        $mail->isHTML(true);
        $mail->Subject = 'Promemoria sessione di coaching';
        $mail->Body = "<h1>Promemoria sessione di coaching</h1>
                       <p>Ciao $nome_utente,</p>
                       <p>Ti ricordiamo che hai una sessione di coaching programmata per il $data_sessione alle $ora_sessione.</p>
                       <p>Non vediamo l'ora di aiutarti a raggiungere i tuoi obiettivi!</p>
                       <p>Coaching Platform</p>";

        // Invia l'email
        if ($mail->send()) {
            // Marcatura della prenotazione come email inviata
            $update_query = "UPDATE prenotazioni SET email_inviata = 1 WHERE id_prenotazione = ?";
            $update_stmt = $conn->prepare($update_query);
            $update_stmt->execute([$prenotazione['id_prenotazione']]);
            return "Promemoria inviato a $nome_utente ($email_utente)<br>";
        } else {
            return "Errore nell'invio del promemoria a $nome_utente ($email_utente)<br>";
        }
    } catch (Exception $e) {
        return "Errore nell'invio dell'email: " . $mail->ErrorInfo . "<br>";
    } finally {
        // Pulisce gli indirizzi per il prossimo invio
        $mail->clearAddresses();
    }
}

if (count($prenotazioni) > 0) {
    require 'vendor/autoload.php'; // Assicurati di aver incluso PHPMailer via Composer
    $mail = new PHPMailer(true); // Creazione di un'istanza di PHPMailer

    // Configurazione di PHPMailer
    $mail->isSMTP();
    $mail->Host = 'smtp.mailtrap.io'; // Modifica con il tuo server SMTP
    $mail->SMTPAuth = true;
    $mail->Username = 'username'; // Il tuo nome utente SMTP
    $mail->Password = 'password'; // La tua password SMTP
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->setFrom('no-reply@coachingplatform.com', 'Coaching Platform');

    // Invio promemoria per ogni prenotazione
    $response = '';
    foreach ($prenotazioni as $prenotazione) {
        $response .= invia_promemoria($prenotazione, $mail, $conn);
    }

    echo $response;
} else {
    echo "Non ci sono sessioni da ricordare per domani.";
}
?>



