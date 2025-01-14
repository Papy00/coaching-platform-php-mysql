<?php
session_start();
include('includes/db.php');

// Recupera l'ID della sessione dalla query string (usando session_id)
$session_id = $_GET['session_id'] ?? null;

// Se l'ID sessione non è valido, interrompi
if (!$session_id) {
    die('Errore: ID sessione non valido.');
}

// Ottieni i dettagli della sessione dal database
$stmt = $conn->prepare("SELECT * FROM sessione WHERE id_sessione = ?");
$stmt->execute([$session_id]);
$session = $stmt->fetch();

// Se la sessione non esiste
if (!$session) {
    die('Errore: La sessione con ID ' . htmlspecialchars($session_id) . ' non esiste.');
}

// Se l'utente prenota la sessione
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Prenotazione della sessione
    $stmt = $conn->prepare("UPDATE sessione SET id_cliente = ?, stato = 'prenotata' WHERE id_sessione = ?");
    $stmt->execute([$_SESSION['id_utente'], $session_id]);

    if ($stmt->rowCount() > 0) {
        // Successo
        header("Location: feedback.php?session_id=" . $session_id);
        exit();
    } else {
        // Errore
        die('Errore durante la prenotazione della sessione.');
    }
}
?>

<h1>Prenota Sessione</h1>
<p>Coach/Mentor: <?php echo htmlspecialchars($session['id_coach_mentor']); ?>, Data: <?php echo htmlspecialchars($session['data_ora']); ?></p>
<form action="session.php?session_id=<?php echo htmlspecialchars($session['id_sessione']); ?>" method="POST">
    <button type="submit">Prenota</button>
</form>
