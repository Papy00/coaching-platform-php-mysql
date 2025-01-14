<?php
// Aggiungi coach_mentor
include('includes/db.php'); // Assicurati che la connessione al DB sia corretta
include('includes/auth.php'); // Assicurati che l'utente sia autenticato

// Verifica se l'utente è loggato
if (!isset($_SESSION['id_utente'])) {
    header("Location: login.php");
    exit(); // Per garantire che non venga eseguito altro codice
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Recupera i dati inviati tramite il form
    $id_utente = $_SESSION['id_utente']; // L'ID dell'utente loggato
    $descrizione = $_POST['descrizione'];
    $esperienza = $_POST['esperienza'];
    $tariffe = $_POST['tariffe'];
    $disponibilita = $_POST['disponibilita'];
    $specializzazione = $_POST['specializzazione'];
    
    // Gestione dell'upload della foto
    $foto = ''; // Percorso foto vuoto inizialmente

    if ($_FILES['foto']['error'] == 0) {
        $target_dir = "uploads/"; // Directory di destinazione per le foto
        $target_file = $target_dir . basename($_FILES["foto"]["name"]);

        // Verifica se il file è un'immagine (opzionale)
        $check = getimagesize($_FILES["foto"]["tmp_name"]);
        if ($check !== false) {
            // Sposta il file caricato nella directory di destinazione
            if (move_uploaded_file($_FILES["foto"]["tmp_name"], $target_file)) {
                $foto = $target_file; // Salva il percorso dell'immagine
            } else {
                echo "Errore nel caricamento della foto.";
                exit;
            }
        } else {
            echo "Il file non è un'immagine.";
            exit;
        }
    }

    // Prepara la query per inserire i dati nella tabella
    $sql = "INSERT INTO coach_mentor (id_utente, descrizione, esperienza, tariffe, disponibilita, foto, specializzazione) 
            VALUES (?, ?, ?, ?, ?, ?, ?)";

    // Verifica se la connessione è valida
    if ($conn) {
        try {
            $stmt = $conn->prepare($sql);
            $stmt->execute([$id_utente, $descrizione, $esperienza, $tariffe, $disponibilita, $foto, $specializzazione]);
            echo "Coach/Mentor aggiunto con successo!";
        } catch (PDOException $e) {
            // Gestione degli errori
            echo "Errore nell'inserimento dei dati: " . $e->getMessage();
        }
    } else {
        echo "Errore nella connessione al database.";
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aggiungi Coach/Mentor</title>
    <link rel="stylesheet" href="css/cssaddcoach.css"> <!-- Link al tuo file CSS -->
</head>
<body>
    <h1>Aggiungi Coach/Mentor</h1>

    <!-- Form per inserire i dati del coach/mentor -->
    <form action="add_coach.php" method="POST" enctype="multipart/form-data">
        <label for="descrizione">Descrizione:</label>
        <textarea name="descrizione" required></textarea>

        <label for="esperienza">Esperienza (anni):</label>
        <input type="number" name="esperienza" required>

        <label for="tariffe">Tariffe (€):</label>
        <input type="number" name="tariffe" required>

        <label for="disponibilita">Disponibilità:</label>
        <input type="text" name="disponibilita" required>

        <label for="foto">Foto (URL o percorso relativo):</label>
        <input type="file" name="foto" accept="image/*" required>

        <label for="specializzazione">Specializzazione:</label>
        <input type="text" name="specializzazione" required>

        <button type="submit">Aggiungi Coach/Mentor</button>
    </form>
</body>
</html>
