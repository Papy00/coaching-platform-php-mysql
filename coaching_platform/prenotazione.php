<?php
session_start();
include('includes/db.php');
include('includes/functions.php');

// Verifica se l'utente è loggato
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

if (!isset($_GET['id_coach_mentor'])) {
    header("Location: search.php");
    exit();
}

$id_coach_mentor = $_GET['id_coach_mentor'];

// Recupera i dati del coach/mentor selezionato
$query = "
    SELECT u.nome, u.cognome, u.email as coach_email, cm.specializzazione, cm.tariffe, cm.disponibilita
    FROM utente u
    LEFT JOIN coach_mentor cm ON u.id_utente = cm.id_utente
    WHERE u.id_utente = ?
";
$stmt = $conn->prepare($query);
$stmt->execute([$id_coach_mentor]);
$coach = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$coach) {
    echo "Coach/mentor non trovato!";
    exit();
}

// Recupera i dati dell'utente loggato
$id_utente = $_SESSION['id_utente'];
$stmt = $conn->prepare("SELECT nome, cognome, email FROM utente WHERE id_utente = ?");
$stmt->execute([$id_utente]);
$utente = $stmt->fetch(PDO::FETCH_ASSOC);

// Funzione per inviare email di conferma
function sendConfirmationEmail($email, $nome_utente, $nome_coach, $data_sessione, $ora_sessione) {
    $subject = "Conferma Prenotazione Sessione";
    $message = "Ciao $nome_utente,\n\nLa tua sessione con il coach $nome_coach è stata prenotata per il $data_sessione alle $ora_sessione.\n\nCordiali saluti,\nLa tua piattaforma di Coaching";
    $headers = "From: no-reply@tuosito.com";

    mail($email, $subject, $message, $headers);
}

// Aggiungi la logica per salvare la prenotazione nel database
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $data_sessione = $_POST['data_sessione'];
    $ora_sessione = $_POST['ora_sessione'];
    
    // Inserisce la prenotazione nel database
    $stmt = $conn->prepare("INSERT INTO prenotazioni (id_utente, id_coach_mentor, data_sessione, ora_sessione) VALUES (?, ?, ?, ?)");
    $stmt->execute([$id_utente, $id_coach_mentor, $data_sessione, $ora_sessione]);

    // Invia la conferma via email all'utente
    sendConfirmationEmail($utente['email'], $utente['nome'], $coach['nome'], $data_sessione, $ora_sessione);
    
    // Invia la conferma via email al coach
    sendConfirmationEmail($coach['coach_email'], $utente['nome'], $coach['nome'], $data_sessione, $ora_sessione);

    // Messaggio di conferma
    echo "<h2>Prenotazione effettuata con successo!</h2>";
    echo "<p>La tua sessione con $coach[nome] $coach[cognome] è stata prenotata per il $data_sessione alle $ora_sessione.</p>";
    echo "<p>Un'email di conferma è stata inviata all'indirizzo: $utente[email].</p>";
    echo "<p>Verrai reindirizzato alla tua dashboard...</p>";

    header("refresh:5;url=dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Prenotazione Sessione</title>

    <!-- Riferimento al file style.css nella sottocartella css -->
    <link rel="stylesheet" href="css/style.css">
</head>
<body>

<div class="container">
    <h1>Prenota una sessione con <?php echo htmlspecialchars($coach['nome'] . ' ' . $coach['cognome']); ?></h1>

    <form action="prenotazione.php?id_coach_mentor=<?php echo $id_coach_mentor; ?>" method="POST">
        <label for="data_sessione">Data della sessione:</label>
        <input type="date" name="data_sessione" required><br>

        <label for="ora_sessione">Ora della sessione:</label>
        <input type="time" name="ora_sessione" required><br>

        <button type="submit">Conferma prenotazione</button>
    </form>
</div>

</body>
</html>
