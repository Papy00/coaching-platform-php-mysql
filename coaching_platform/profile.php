<?php
// profile.php
include('includes/auth.php');
if (!isset($_SESSION['id_utente'])) {
    header("Location: login.php");
    exit();
}

include('includes/db.php');
$stmt = $conn->prepare("SELECT * FROM utente WHERE id_utente = ?");
$stmt->execute([$_SESSION['id_utente']]);
$user = $stmt->fetch();

if (!$user) {
    // Se l'utente non esiste, reindirizza o mostra un messaggio di errore
    die("Errore: Utente non trovato.");
}

// Modifica del profilo
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Verifica il token CSRF
    if ($_POST['csrf_token'] !== $_SESSION['csrf_token']) {
        die("Errore: Token CSRF non valido.");
    }

    $nome = $_POST['nome'];
    $cognome = $_POST['cognome'];
    $email = $_POST['email'];
    
    // Validazione base
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $responseMessage = "Errore: Email non valida.";
        $responseClass = "error";
    } else {
        // Aggiornamento dei dati nel database
        $stmt = $conn->prepare("UPDATE utente SET nome = ?, cognome = ?, email = ? WHERE id_utente = ?");
        if ($stmt->execute([$nome, $cognome, $email, $_SESSION['id_utente']])) {
            $responseMessage = "Profilo aggiornato con successo!";
            $responseClass = "success";
        } else {
            $responseMessage = "Errore durante l'aggiornamento del profilo.";
            $responseClass = "error";
        }
    }
}

// Genera un nuovo token CSRF per il form
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Il mio Profilo</title>
    <link rel="stylesheet" href="css/cssprofile.css"> <!-- Include il CSS personalizzato -->
    <style>
        /* Aggiungi qui i tuoi stili per il profilo */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }

        .sidebar {
            width: 250px;
            height: 100%;
            background-color: #333;
            color: white;
            position: fixed;
            top: 0;
            left: 0;
            padding: 20px;
        }

        .sidebar .logo {
            font-size: 24px;
            font-weight: bold;
            margin-bottom: 20px;
        }

        .sidebar ul {
            list-style: none;
            padding: 0;
        }

        .sidebar ul li a {
            color: white;
            text-decoration: none;
            display: block;
            padding: 10px;
            margin-bottom: 10px;
        }

        .sidebar ul li a.active {
            background-color: #4CAF50;
        }

        .main-content {
            margin-left: 260px;
            padding: 20px;
        }

        .header h1 {
            color: #333;
        }

        .profile-form {
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            max-width: 600px;
            margin: 0 auto;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 1rem;
            cursor: pointer;
            width: 100%;
        }

        button:hover {
            background-color: #45a049;
        }

        .response-message {
            margin-top: 20px;
            text-align: center;
            font-size: 1.2rem;
        }

        .response-message.success {
            color: green;
        }

        .response-message.error {
            color: red;
        }

    </style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
    <div class="logo">Coaching Platform</div>
    <ul>
        <li><a href="dashboard.php">Dashboard</a></li>
        <li><a href="profile.php" class="active">Il mio Profilo</a></li>
        <li><a href="search.php">Cerca una sessione</a></li>
        <li><a href="feedback.php">I tuoi feedback</a></li>
        <li><a href="messages.php">I tuoi messaggi</a></li>
        <li><a href="logout.php">Logout</a></li>
    </ul>
</div>

<!-- Main Content -->
<div class="main-content">
    <div class="header">
        <h1>Il mio Profilo</h1>
    </div>

    <!-- Messaggio di risposta -->
    <?php if (isset($responseMessage)): ?>
        <div class="response-message <?php echo $responseClass; ?>">
            <?php echo $responseMessage; ?>
        </div>
    <?php endif; ?>

    <!-- Form di modifica profilo -->
    <div class="profile-form">
        <form action="profile.php" method="POST">
            <input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">

            <div class="form-group">
                <label for="nome">Nome</label>
                <input type="text" id="nome" name="nome" value="<?php echo htmlspecialchars($user['nome']); ?>" required>
            </div>
            <div class="form-group">
                <label for="cognome">Cognome</label>
                <input type="text" id="cognome" name="cognome" value="<?php echo htmlspecialchars($user['cognome']); ?>" required>
            </div>
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>
            </div>
            <button type="submit">Aggiorna Profilo</button>
        </form>
    </div>
</div>

</body>
</html>

