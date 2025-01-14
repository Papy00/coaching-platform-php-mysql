<?php
// dashboard.php

// Includi il file per l'autenticazione
include('includes/auth.php');
if (!isset($_SESSION['id_utente'])) {
    header("Location: login.php");
    exit();
}

// Connessione al database
include('includes/db.php');

// Recupera l'ID utente dalla sessione
$id_utente = $_SESSION['id_utente'];

// Recupera il tipo di utente
$sql = "SELECT tipo_utente FROM utente WHERE id_utente = :id_utente";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id_utente', $id_utente, PDO::PARAM_INT);
$stmt->execute();
$user = $stmt->fetch(PDO::FETCH_ASSOC);
$tipo_utente = $user ? $user['tipo_utente'] : null;

// Recupera i promemoria delle sessioni future per l'utente
$oggi = date('Y-m-d');
$sql_promemoria = "
    SELECT p.id_prenotazione, p.data_sessione, p.ora_sessione, cm.nome AS coach_nome
    FROM prenotazioni p
    INNER JOIN utente cm ON p.id_coach_mentor = cm.id_utente
    WHERE p.id_utente = :id_utente AND p.data_sessione >= :oggi
    ORDER BY p.data_sessione, p.ora_sessione
";
$stmt_promemoria = $conn->prepare($sql_promemoria);
$stmt_promemoria->bindParam(':id_utente', $id_utente, PDO::PARAM_INT);
$stmt_promemoria->bindParam(':oggi', $oggi, PDO::PARAM_STR);
$stmt_promemoria->execute();
$promemorie = $stmt_promemoria->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <link rel="stylesheet" href="css/dashboard.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script src="https://cdn.socket.io/4.6.1/socket.io.min.js"></script>
</head>
<body>
    <div class="dashboard">
        <div class="sidebar">
            <div class="logo">Coaching Platform</div>
            <ul>
                <li class="active"><a href="dashboard.php">Home</a></li>
                <li><a href="profile.php">Profilo</a></li>
                <li><a href="search.php">Cerca sessioni</a></li>
                <li><a href="feedback.php">Feedback</a></li>
                <li><a href="messages.php">Messaggi</a></li>
                <li><a href="logout.php">Logout</a></li>
                <li><a href="promemoria.php">Invia Promemoria</a></li>
                <li><a href="index.php">Torna alla pagina principale</a></li>

            </ul>
        </div>

        <div class="main-content">
            <div class="header">
                <h1>Benvenuto, <?php echo htmlspecialchars($tipo_utente); ?>!</h1>
                <div class="user-info">
                    <img src="images/avatar.png" alt="Avatar" />
                    <span>ID: <?php echo htmlspecialchars($id_utente); ?></span>
                </div>
            </div>

            <div class="statistics">
                <h2>Statistiche</h2>
                <canvas id="sessionChart" width="400" height="200"></canvas>
                <script>
                    const ctx = document.getElementById('sessionChart').getContext('2d');
                    const sessionChart = new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Sessioni', 'Feedback', 'Messaggi'],
                            datasets: [{
                                label: 'Statistiche Utente',
                                data: [12, 19, 3], // Valori statici da sostituire con i dati reali
                                backgroundColor: [
                                    'rgba(75, 192, 192, 0.2)',
                                    'rgba(255, 206, 86, 0.2)',
                                    'rgba(54, 162, 235, 0.2)'
                                ],
                                borderColor: [
                                    'rgba(75, 192, 192, 1)',
                                    'rgba(255, 206, 86, 1)',
                                    'rgba(54, 162, 235, 1)'
                                ],
                                borderWidth: 1
                            }]
                        },
                        options: {
                            scales: {
                                y: {
                                    beginAtZero: true
                                }
                            }
                        }
                    });
                </script>
            </div>

            <div class="suggestions">
                <h2>Suggerimenti</h2>
                <p>Basato sulle tue preferenze:</p>
                <ul>
                    <li>Partecipa al webinar "Migliora la tua leadership".</li>
                    <li>Scopri i migliori mentor per il tuo settore.</li>
                    <li>Invia feedback sulle tue sessioni recenti.</li>
                </ul>
            </div>

            <div class="video-section">
                <h2>Videochiamata</h2>
                <p>Connettiti con il tuo coach o mentor in tempo reale.</p>
                <div id="videoContainer">
                    <video id="localVideo" autoplay muted playsinline></video>
                    <video id="remoteVideo" autoplay playsinline></video>
                </div>
                <button id="startCall">Avvia chiamata</button>
                <button id="endCall" style="display: none;">Termina chiamata</button>
            </div>

            <div id="searchingMessage" class="searching-message" style="display: none;">
                <p>Alla ricerca di un coach/mentor attivo per una sessione.</p>
            </div>

        </div>
    </div>

    <script>
        const socket = io('http://localhost:3000');
        const localVideo = document.getElementById('localVideo');
        const remoteVideo = document.getElementById('remoteVideo');
        const startCallButton = document.getElementById('startCall');
        const endCallButton = document.getElementById('endCall');
        const searchingMessage = document.getElementById('searchingMessage');

        let peerConnection;
        const config = { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] };

        async function startCall() {
            const stream = await navigator.mediaDevices.getUserMedia({ video: true, audio: true });
            localVideo.srcObject = stream;
            peerConnection = new RTCPeerConnection(config);

            stream.getTracks().forEach(track => peerConnection.addTrack(track, stream));
            peerConnection.ontrack = event => {
                remoteVideo.srcObject = event.streams[0];
            };

            // Mostra il pulsante per terminare la chiamata e nascondi il messaggio
            startCallButton.style.display = 'none';
            endCallButton.style.display = 'inline';
            searchingMessage.style.display = 'inline'; // Mostra il messaggio
        }

        function endCall() {
            localVideo.srcObject.getTracks().forEach(track => track.stop());
            remoteVideo.srcObject.getTracks().forEach(track => track.stop());
            peerConnection.close();
            peerConnection = null;

            // Nasconde il pulsante per terminare la chiamata e mostra quello per avviare
            startCallButton.style.display = 'inline';
            endCallButton.style.display = 'none';
            searchingMessage.style.display = 'none'; // Nascondi il messaggio
        }

        startCallButton.addEventListener('click', startCall);
        endCallButton.addEventListener('click', endCall);
    </script>
</body>
</html>


