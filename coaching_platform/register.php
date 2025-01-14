<?php
// Abilita la visualizzazione degli errori
ini_set('display_errors', 1);
error_reporting(E_ALL);

include('includes/auth.php');
include('includes/db.php');

// Gestione della registrazione
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nome = $_POST['nome'] ?? '';
    $cognome = $_POST['cognome'] ?? '';
    $email = $_POST['email'] ?? '';
    $password = $_POST['password'] ?? '';
    $tipo_utente = $_POST['tipo_utente'] ?? '';

    $descrizione = $_POST['descrizione'] ?? '';
    $esperienza = $_POST['esperienza'] ?? '';
    $tariffe = $_POST['tariffe'] ?? '';
    $disponibilita = $_POST['disponibilita'] ?? '';
    $specializzazione = $_POST['specializzazione'] ?? '';
    $foto = $_FILES['foto'] ?? null;

    if (empty($nome) || empty($cognome) || empty($email) || empty($password) || empty($tipo_utente)) {
        echo "I dati del form non sono stati inviati correttamente.";
        exit;
    }

    $query = "INSERT INTO utente (nome, cognome, email, password, tipo_utente, descrizione, esperienza, tariffe, disponibilita, specializzazione, foto) 
              VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($query);
    $stmt->bindValue(1, $nome, PDO::PARAM_STR);
    $stmt->bindValue(2, $cognome, PDO::PARAM_STR);
    $stmt->bindValue(3, $email, PDO::PARAM_STR);
    $stmt->bindValue(4, password_hash($password, PASSWORD_DEFAULT), PDO::PARAM_STR);
    $stmt->bindValue(5, $tipo_utente, PDO::PARAM_STR);
    $stmt->bindValue(6, ($tipo_utente === 'client') ? '' : $descrizione, PDO::PARAM_STR);
    $stmt->bindValue(7, ($tipo_utente === 'client') ? '' : $esperienza, PDO::PARAM_STR);
    $stmt->bindValue(8, ($tipo_utente === 'client') ? '' : $tariffe, PDO::PARAM_STR);
    $stmt->bindValue(9, ($tipo_utente === 'client') ? '' : $disponibilita, PDO::PARAM_STR);
    $stmt->bindValue(10, ($tipo_utente === 'client') ? '' : $specializzazione, PDO::PARAM_STR);
    $stmt->bindValue(11, ($foto && $foto['error'] === 0) ? file_get_contents($foto['tmp_name']) : null, PDO::PARAM_LOB);

    try {
        $stmt->execute();
        echo "<script>alert('Registrazione completata con successo!'); window.location.href='login.php';</script>";
    } catch (PDOException $e) {
        echo "Errore durante la registrazione: " . $e->getMessage();
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrazione</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f9;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            width: 400px;
        }
        h2 {
            text-align: center;
            color: #333;
        }
        .form-container input, .form-container select, .form-container textarea, .form-container button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 4px;
            border: 1px solid #ccc;
            box-sizing: border-box;
        }
        .toggle-password {
            position: absolute;
            right: 20px;
            top: 43%;
            cursor: pointer;
        }
        button {
            background-color: #0066cc;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }
        button:hover {
            background-color: #005bb5;
        }
        .form-container a {
            display: block;
            text-align: center;
            color: #0066cc;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="form-container">
    <h2>Registrazione</h2>
    <form action="register.php" method="POST" enctype="multipart/form-data">
        <input type="text" name="nome" required placeholder="Nome">
        <input type="text" name="cognome" required placeholder="Cognome">
        <input type="email" name="email" required placeholder="Email">
        <div style="position: relative;">
            <input type="password" id="password" name="password" required placeholder="Password">
            <span class="toggle-password" onclick="togglePassword()">👁️</span>
        </div>
        <select name="tipo_utente" id="tipo_utente" required>
            <option value="client">Cliente</option>
            <option value="coach">Coach</option>
            <option value="mentor">Mentor</option>
        </select>

        <div id="coach_mentor_fields">
            <textarea name="descrizione" placeholder="Descrizione"></textarea>
            <textarea name="esperienza" placeholder="Esperienza"></textarea>
            <input type="text" name="tariffe" placeholder="Tariffe">
            <input type="text" name="disponibilita" placeholder="Disponibilità">
            <input type="text" name="specializzazione" placeholder="Specializzazione">
            <input type="file" name="foto" accept="image/*">
        </div>

        <button type="submit">Registrati</button>
    </form>
    <a href="login.php">Hai già un account? Accedi</a>
</div>

<script>
    function togglePassword() {
        var passwordField = document.getElementById('password');
        if (passwordField.type === 'password') {
            passwordField.type = 'text';
        } else {
            passwordField.type = 'password';
        }
    }
</script>

</body>
</html>