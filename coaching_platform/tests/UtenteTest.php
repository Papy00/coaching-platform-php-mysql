<?php

use PHPUnit\Framework\TestCase;

class UtenteTest extends TestCase
{
    private $pdo;

    protected function setUp(): void
    {
        $this->pdo = new PDO('mysql:host=localhost;dbname=coaching_platform', 'root', '');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Disabilita i controlli sulle chiavi esterne per evitare errori durante il delete
        $this->pdo->exec("SET foreign_key_checks = 0;");
        
        // Elimina i dati dalle tabelle, evitando il TRUNCATE per tabelle con vincoli FK
        $this->pdo->exec("DELETE FROM utente;");
        
        // Ritorna i controlli sulle chiavi esterne a true
        $this->pdo->exec("SET foreign_key_checks = 1;");
    }

    public function testInsertUtente()
    {
        // Inserisci un nuovo utente
        $stmt = $this->pdo->prepare("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([1, 'Alice', 'Smith', 'alice@example.com', 'password1', 'client']);
        
        $this->assertTrue($result);

        // Verifica che l'utente sia stato inserito
        $stmt = $this->pdo->prepare("SELECT * FROM utente WHERE id_utente = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals('Alice', $data['nome']);
        $this->assertEquals('Smith', $data['cognome']);
        $this->assertEquals('alice@example.com', $data['email']);
        $this->assertEquals('client', $data['tipo_utente']);
        $this->assertNotNull($data['data_registrazione']);
    }

    public function testUpdateUtente()
    {
        // Inserisci un utente
        $this->pdo->exec("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES (1, 'Alice', 'Smith', 'alice@example.com', 'password1', 'client')");

        // Aggiorna le informazioni dell'utente
        $stmt = $this->pdo->prepare("UPDATE utente SET nome = ?, cognome = ?, email = ? WHERE id_utente = ?");
        $result = $stmt->execute(['Alice', 'Johnson', 'alice.johnson@example.com', 1]);

        $this->assertTrue($result);

        // Verifica l'aggiornamento
        $stmt = $this->pdo->prepare("SELECT * FROM utente WHERE id_utente = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals('Alice', $data['nome']);
        $this->assertEquals('Johnson', $data['cognome']);
        $this->assertEquals('alice.johnson@example.com', $data['email']);
    }

    public function testDeleteUtente()
    {
        // Inserisci un utente
        $this->pdo->exec("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES (1, 'Alice', 'Smith', 'alice@example.com', 'password1', 'client')");

        // Elimina l'utente
        $stmt = $this->pdo->prepare("DELETE FROM utente WHERE id_utente = ?");
        $result = $stmt->execute([1]);

        $this->assertTrue($result);

        // Verifica che l'utente sia stato eliminato
        $stmt = $this->pdo->prepare("SELECT * FROM utente WHERE id_utente = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertFalse($data);  // Non ci dovrebbe essere alcun dato
    }

    public function testDataRegistrazione()
    {
        // Inserisci un nuovo utente
        $stmt = $this->pdo->prepare("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES (?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([1, 'Alice', 'Smith', 'alice@example.com', 'password1', 'client']);
        
        $this->assertTrue($result);

        // Verifica che la data di registrazione sia stata impostata
        $stmt = $this->pdo->prepare("SELECT data_registrazione FROM utente WHERE id_utente = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertNotNull($data['data_registrazione']);
        $this->assertGreaterThanOrEqual(date('Y-m-d H:i:s', strtotime('-1 minute')), $data['data_registrazione']);
    }

    protected function tearDown(): void
    {
        // Elimina i dati dalla tabella utente
        $this->pdo->exec("DELETE FROM utente;");
        $this->pdo = null;
    }
}
