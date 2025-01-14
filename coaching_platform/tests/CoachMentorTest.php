<?php

use PHPUnit\Framework\TestCase;

class CoachMentorTest extends TestCase
{
    private $pdo;

    protected function setUp(): void
    {
        // Connessione al database
        $this->pdo = new PDO('mysql:host=localhost;dbname=coaching_platform', 'root', '');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function testInsertCoachMentor()
    {
        // Inserimento di un utente prima dell'inserimento in coach_mentor
        $stmt = $this->pdo->prepare("INSERT INTO utente (id_utente, nome, cognome, email, password, tipo_utente) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([1, 'Alice', 'Smith', 'alice@example.com', 'password123', 'coach']);
        
        // Verifica che l'utente sia stato inserito
        $stmt = $this->pdo->prepare("SELECT * FROM utente WHERE id_utente = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertEquals('Alice', $data['nome']);
        
        // Inserimento dati nella tabella coach_mentor
        $stmt = $this->pdo->prepare("INSERT INTO coach_mentor (id_utente, descrizione, esperienza, tariffe, disponibilita, foto, specializzazione) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            1, // id_utente
            'Coach esperto in leadership', // descrizione
            '10 anni di esperienza nel settore', // esperienza
            50.00, // tariffe
            'Lunedì-Venerdì, 9-17', // disponibilita
            'path/to/foto.jpg', // foto
            'Leadership' // specializzazione
        ]);

        // Verifica che l'inserimento sia riuscito
        $this->assertTrue($result);

        // Recupero dati per verificare l'inserimento
        $stmt = $this->pdo->query("SELECT * FROM coach_mentor WHERE id_utente = 1");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Validazione dei dati inseriti
        $this->assertEquals('Coach esperto in leadership', $data['descrizione']);
        $this->assertEquals('10 anni di esperienza nel settore', $data['esperienza']);
        $this->assertEquals(50.00, $data['tariffe']);
        $this->assertEquals('Lunedì-Venerdì, 9-17', $data['disponibilita']);
        $this->assertEquals('path/to/foto.jpg', $data['foto']);
        $this->assertEquals('Leadership', $data['specializzazione']);
    }

    protected function tearDown(): void
    {
        // Disabilita i vincoli di foreign key
        $this->pdo->exec("SET foreign_key_checks = 0");

        // Pulizia del database dopo i test
        $this->pdo->exec("TRUNCATE TABLE coach_mentor");
        $this->pdo->exec("TRUNCATE TABLE utente");

        // Riabilita i vincoli di foreign key
        $this->pdo->exec("SET foreign_key_checks = 1");

        // Rilascia la connessione
        $this->pdo = null;
    }
}
