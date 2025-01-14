<?php

use PHPUnit\Framework\TestCase;

class MessagesTest extends TestCase
{
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('mysql:host=localhost;dbname=coaching_platform', 'root', '');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Disabilita i controlli sulle chiavi esterne per evitare errori durante il delete
        $this->pdo->exec("SET foreign_key_checks = 0;");
        
        // Elimina i dati dalle tabelle, evitando il TRUNCATE per tabelle con vincoli FK
        $this->pdo->exec("DELETE FROM messages;");
        $this->pdo->exec("DELETE FROM prenotazioni;");
        $this->pdo->exec("DELETE FROM coach_mentor;");
        $this->pdo->exec("DELETE FROM utente;");

        // Ritorna i controlli sulle chiavi esterne a true
        $this->pdo->exec("SET foreign_key_checks = 1;");

        // Inserisci utenti di test
        $this->pdo->exec("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES
            (1, 'Alice', 'Smith', 'alice@example.com', 'password1', 'client'),
            (2, 'Bob', 'Johnson', 'bob@example.com', 'password2', 'coach');");
    }

    public function testInsertMessage()
    {
        // Inserisci un messaggio
        $stmt = $this->pdo->prepare("INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (?, ?, ?, ?)");
        $result = $stmt->execute([1, 2, 'Hello, Bob!', 'unread']);
        $this->assertTrue($result);

        // Verifica il messaggio inserito
        $stmt = $this->pdo->query("SELECT * FROM messages WHERE sender_id = 1 AND receiver_id = 2");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals('Hello, Bob!', $data['message']);
        $this->assertEquals('unread', $data['status']);
    }

    public function testUpdateMessageStatus()
    {
        // Inserisci un messaggio
        $this->pdo->exec("INSERT INTO messages (sender_id, receiver_id, message, status) VALUES (1, 2, 'Hello, Bob!', 'unread')");

        // Aggiorna lo stato del messaggio
        $stmt = $this->pdo->prepare("UPDATE messages SET status = ? WHERE sender_id = ? AND receiver_id = ?");
        $result = $stmt->execute(['read', 1, 2]);
        $this->assertTrue($result);

        // Verifica l'aggiornamento
        $stmt = $this->pdo->query("SELECT status FROM messages WHERE sender_id = 1 AND receiver_id = 2");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals('read', $data['status']);
    }

    protected function tearDown(): void
    {
        // Elimina i dati dalle tabelle correlate prima
        $this->pdo->exec("DELETE FROM prenotazioni;");
        $this->pdo->exec("DELETE FROM coach_mentor;");
        $this->pdo->exec("DELETE FROM messages;");
        $this->pdo->exec("DELETE FROM utente;");

        // Riavvia la connessione PDO
        $this->pdo = null;
    }
}



