<?php
// messages.php
session_start();
include('includes/db.php');
include('includes/functions.php');

// Verifica se l'utente è loggato
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['id_utente'];

// Gestione invio messaggio
if (isset($_POST['send_message'])) {
    $receiver_id = $_POST['receiver_id'];
    $message = $_POST['message'];
    
    // Inserisci il messaggio nel database
    $query = "INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (?, ?, ?, 'unread')";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $user_id, PDO::PARAM_INT); // Lega il primo parametro
    $stmt->bindValue(2, $receiver_id, PDO::PARAM_INT); // Lega il secondo parametro
    $stmt->bindValue(3, $message, PDO::PARAM_STR); // Lega il terzo parametro
    $stmt->execute();
    
    // Reindirizza alla stessa pagina dopo aver inviato il messaggio
    header("Location: messages.php");
    exit();
}

// Se un messaggio viene letto, aggiorna il suo stato
if (isset($_GET['read_message_id'])) {
    mark_message_as_read($_GET['read_message_id']);
    header("Location: messages.php");
    exit();
}

// Recupera i messaggi ricevuti
$messages = get_messages($user_id) ?? []; // Se non ci sono messaggi, assegna un array vuoto

// Funzione di ricerca messaggi
if (isset($_GET['search'])) {
    $search = $_GET['search'];
    $messages = search_messages($user_id, $search);
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Messaggi</title>
    <link rel="stylesheet" href="css/messages.css">
</head>
<body>

    <header>
        <nav>
            <ul>
                <li><a href="index.php">Home</a></li>
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="logout.php">Logout</a></li>
            </ul>
        </nav>
    </header>

    <main>
        <div class="container">
            <h1>Messaggi</h1>

            <!-- Form di invio messaggi -->
            <form method="POST" action="messages.php">
                <label for="receiver_id">Destinatario (ID):</label>
                <input type="number" name="receiver_id" id="receiver_id" required>
                
                <label for="message">Messaggio:</label>
                <textarea name="message" id="message" required></textarea>
                
                <button type="submit" name="send_message">Invia Messaggio</button>
            </form>

            <!-- Barra di ricerca messaggi -->
            <form method="GET" action="messages.php">
                <input type="text" name="search" placeholder="Cerca messaggi..." value="<?php echo isset($search) ? htmlspecialchars($search) : ''; ?>">
                <button type="submit">Cerca</button>
            </form>

            <?php if ($messages): ?>
                <ul>
                    <?php foreach ($messages as $message): ?>
                        <li class="<?php echo $message['status'] == 'unread' ? 'unread' : 'read'; ?>">
                            <strong><?php echo htmlspecialchars($message['nome'] . ' ' . $message['cognome']); ?>:</strong> 
                            <?php echo htmlspecialchars($message['message']); ?>
                            <small><?php echo $message['created_at']; ?></small>
                            <?php if ($message['status'] == 'unread'): ?>
                                <a href="messages.php?read_message_id=<?php echo $message['id']; ?>">Segna come letto</a>
                            <?php endif; ?>
                        </li>
                    <?php endforeach; ?>
                </ul>
            <?php else: ?>
                <p>Non hai messaggi.</p>
            <?php endif; ?>
        </div>
    </main>

    <footer>
        <p>&copy; 2024 Coaching Platform. Tutti i diritti riservati.</p>
    </footer>

</body>
</html>
