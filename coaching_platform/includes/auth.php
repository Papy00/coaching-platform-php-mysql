<?php
// auth.php
session_start();
include('db.php');  // Assicurati che il percorso sia corretto

// Funzione per registrare un nuovo utente
function register($nome, $cognome, $email, $password, $tipo_utente) {
    global $conn;  // Usa la variabile globale $conn definita in db.php
    try {
        $stmt = $conn->prepare("INSERT INTO utente (nome, cognome, email, password, tipo_utente, data_registrazione) VALUES (?, ?, ?, ?, ?, NOW())");
        $stmt->execute([$nome, $cognome, $email, password_hash($password, PASSWORD_DEFAULT), $tipo_utente]);
    } catch (PDOException $e) {
        // Gestione degli errori
        echo "Errore durante la registrazione: " . $e->getMessage();
        return false;
    }
    return true;
}

// Funzione per il login
function login($email, $password) {
    global $conn;  // Usa la variabile globale $conn definita in db.php
    try {
        $stmt = $conn->prepare("SELECT * FROM utente WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['id_utente'] = $user['id_utente'];
            $_SESSION['tipo_utente'] = $user['tipo_utente'];
            return true;
        }
    } catch (PDOException $e) {
        // Gestione degli errori
        echo "Errore durante il login: " . $e->getMessage();
    }
    return false;
}

// Funzione per il logout
function logout() {
    session_unset();
    session_destroy();
}
?>