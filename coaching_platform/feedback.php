<?php
// feedback.php
include('includes/db.php');

// Verifica se la richiesta è di tipo POST (invio del modulo)
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Ottieni i dati dalla richiesta (POST)
    $id_sessione = $_POST['id_sessione'];
    $id_utente = $_POST['id_utente'];
    $id_coach_mentor = $_POST['id_coach_mentor'];
    $valutazione = $_POST['valutazione'];
    $commento = htmlspecialchars($_POST['commento'], ENT_QUOTES, 'UTF-8');

    // Verifica che la valutazione sia tra 1 e 5
    if ($valutazione >= 1 && $valutazione <= 5) {
        // Prepara la query SQL per inserire la recensione nel database
        $sql = "INSERT INTO recensioni (id_sessione, id_utente, id_coach_mentor, valutazione, commento) 
                VALUES (?, ?, ?, ?, ?)";

        if ($stmt = $conn->prepare($sql)) {
            // Associa i parametri
            $stmt->bind_param("iiiis", $id_sessione, $id_utente, $id_coach_mentor, $valutazione, $commento);

            // Esegui la query
            if ($stmt->execute()) {
                $responseMessage = "Recensione aggiunta con successo!";
                $responseClass = 'success';
            } else {
                $responseMessage = "Errore nell'aggiungere la recensione.";
                $responseClass = 'error';
            }
        }
    } else {
        $responseMessage = "La valutazione deve essere tra 1 e 5.";
        $responseClass = 'error';
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lascia una recensione</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- Collega il file CSS esterno -->
    <style>
        /* Stili per il modulo di recensione */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h2 {
            text-align: center;
            color: #333;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-weight: bold;
            margin-bottom: 5px;
            margin-top: 10px;
        }

        input, textarea {
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 1rem;
        }

        input[type="number"] {
            max-width: 100px;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
        }

        button:hover {
            background-color: #45a049;
        }

        #responseMessage {
            margin-top: 20px;
            text-align: center;
            font-size: 1.2rem;
        }

        .success {
            color: green;
        }

        .error {
            color: red;
        }
    </style>
</head>
<body>

    <div class="container">
        <h2>Lascia una recensione per il Coach/Mentor</h2>

        <!-- Mostra messaggi di risposta -->
        <?php if (isset($responseMessage)): ?>
            <div id="responseMessage" class="<?php echo $responseClass; ?>">
                <?php echo $responseMessage; ?>
            </div>
        <?php endif; ?>

        <!-- Form di invio recensione -->
        <form id="feedbackForm" method="POST" action="">
            <label for="id_sessione">ID Sessione:</label>
            <input type="number" id="id_sessione" name="id_sessione" required><br>

            <label for="id_utente">ID Utente:</label>
            <input type="number" id="id_utente" name="id_utente" required><br>

            <label for="id_coach_mentor">ID Coach/Mentor:</label>
            <input type="number" id="id_coach_mentor" name="id_coach_mentor" required><br>

            <label for="valutazione">Valutazione (1-5):</label>
            <input type="number" id="valutazione" name="valutazione" min="1" max="5" required><br>

            <label for="commento">Commento:</label><br>
            <textarea id="commento" name="commento" rows="4" required></textarea><br>

            <button type="submit">Invia Recensione</button>
        </form>
    </div>

    <script>
        document.getElementById('feedbackForm').addEventListener('submit', function(event) {
            event.preventDefault();  // Impedisce l'invio del modulo tradizionale

            var formData = new FormData(this);

            // Esegui la richiesta AJAX per inviare il modulo
            fetch('feedback.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.text())  // Risposta in formato testo
            .then(data => {
                // Mostra la risposta (successo o errore)
                document.getElementById('responseMessage').innerHTML = data;
            })
            .catch(error => {
                console.error('Errore:', error);
                document.getElementById('responseMessage').innerHTML = "<p class='error'>Errore durante l'invio della recensione.</p>";
            });
        });
    </script>

</body>
</html>
