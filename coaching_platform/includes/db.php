
<?php
// db.php
$host = 'localhost';
$dbname = 'coaching_platform';
$username = 'root';   // Modifica con il tuo nome utente di MySQL
$password = '';       // Modifica con la tua password di MySQL

// Connessione al database
try {
    // Set the charset to utf8mb4 for better Unicode support
    $dsn = "mysql:host=$host;dbname=$dbname;charset=utf8mb4";
    $conn = new PDO($dsn, $username, $password);  // Definiamo la variabile $conn
    
    // Impostiamo il comportamento della connessione
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn->setAttribute(PDO::ATTR_EMULATE_PREPARES, false);
} catch (PDOException $e) {
    // Log dell'errore in un file (opzionale)
    error_log($e->getMessage(), 3, 'errors.log');
    
    // Visualizza un messaggio generico di errore
    echo "Errore di connessione al database.";
    exit;
}
?>