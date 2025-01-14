<?php
// Includi il file di connessione al database
include('includes/db.php');

// Verifica se è stato passato l'ID del coach/mentor tramite GET
if (isset($_GET['id_coach_mentor'])) {
    $id_coach_mentor = $_GET['id_coach_mentor'];

    // Prepara la query SQL per ottenere le recensioni del coach/mentor
    $sql = "SELECT r.valutazione, r.commento, u.nome, u.cognome 
            FROM recensioni r
            JOIN utente u ON r.id_utente = u.id_utente
            WHERE r.id_coach_mentor = :id_coach_mentor";

    // Prepara la dichiarazione con PDO
    $stmt = $conn->prepare($sql);

    // Associa il parametro
    $stmt->bindValue(':id_coach_mentor', $id_coach_mentor, PDO::PARAM_INT);

    // Esegui la query
    $stmt->execute();

    // Ottieni il risultato
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Controlla se ci sono recensioni
    if (count($result) > 0) {
        // Inizia la visualizzazione delle recensioni
        echo "<h2>Recensioni per il Coach/Mentor</h2>";

        // Cicla tra tutte le recensioni e mostralo
        foreach ($result as $row) {
            echo "<div class='review'>";
            echo "<strong>" . htmlspecialchars($row['nome']) . " " . htmlspecialchars($row['cognome']) . "</strong><br>";
            echo "<strong>Valutazione:</strong> " . htmlspecialchars($row['valutazione']) . "/5<br>";
            echo "<strong>Commento:</strong> " . nl2br(htmlspecialchars($row['commento'])) . "<br><br>";
            echo "</div>";
        }
    } else {
        echo "<p>Non ci sono recensioni per questo coach/mentor ancora.</p>";
    }
} else {
    echo "<p>ID del coach/mentor non fornito.</p>";
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recensioni Coach/Mentor</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        h2 {
            text-align: center;
            color: #333;
            margin-top: 20px;
        }
        .review {
            background-color: #ffffff;
            padding: 15px;
            margin: 10px auto;
            width: 80%;
            border-radius: 5px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
        }
        .review strong {
            color: #0056b3;
        }
        .review p {
            color: #555;
        }
        .review {
            border: 1px solid #ddd;
            margin-top: 10px;
        }
    </style>
</head>
<body>

    <!-- Il PHP qui sotto genererà dinamicamente le recensioni -->
    <div class="container">
        <?php
        // Visualizza le recensioni per il coach/mentor
        if (isset($_GET['id_coach_mentor'])) {
            include('visualizza_recensioni.php');
        }
        ?>
    </div>

</body>
</html>

