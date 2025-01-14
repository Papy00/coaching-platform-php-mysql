<?php

use PHPUnit\Framework\TestCase;

class FeedbackTest extends TestCase
{
    private $pdo;

    protected function setUp(): void
    {
        // Connessione al database
        $this->pdo = new PDO('mysql:host=localhost;dbname=coaching_platform', 'root', '');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Disabilita i vincoli di chiave esterna
        $this->pdo->exec("SET foreign_key_checks = 0");

        // Reset delle tabelle coinvolte
        $this->pdo->exec("TRUNCATE TABLE feedback");
        $this->pdo->exec("TRUNCATE TABLE sessione");

        // Inserisci un record fittizio nella tabella sessione
        $stmt = $this->pdo->prepare(
            "INSERT INTO sessione (id_sessione, id_coach_mentor, id_cliente, data_ora, stato, link_videochiamata) 
             VALUES (?, ?, ?, ?, ?, ?)"
        );
        $stmt->execute([
            1,                  // id_sessione
            1,                  // id_coach_mentor (assicurati che esista nella tabella coach_mentor)
            1,                  // id_cliente
            '2024-12-11 10:00:00', // data_ora
            'prenotata',        // stato
            'https://example.com/video' // link_videochiamata
        ]);
    }

    public function testInsertFeedback()
    {
        // Inserimento di un feedback
        $stmt = $this->pdo->prepare(
            "INSERT INTO feedback (id_sessione, id_cliente, testo_feedback, data_feedback) 
             VALUES (?, ?, ?, ?)"
        );
        $result = $stmt->execute([
            1,                          // id_sessione (deve esistere nella tabella sessione)
            1,                          // id_cliente
            'Ottima sessione, molto utile!', // testo_feedback
            '2024-12-11 10:30:00'       // data_feedback
        ]);

        // Verifica che l'inserimento sia riuscito
        $this->assertTrue($result);

        // Recupera i dati per verificarli
        $stmt = $this->pdo->query("SELECT * FROM feedback WHERE id_feedback = 1");
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Validazione dei dati inseriti
        $this->assertEquals(1, $data['id_sessione']);
        $this->assertEquals(1, $data['id_cliente']);
        $this->assertEquals('Ottima sessione, molto utile!', $data['testo_feedback']);
        $this->assertEquals('2024-12-11 10:30:00', $data['data_feedback']);
    }

    protected function tearDown(): void
    {
        // Pulizia del database dopo i test
        $this->pdo->exec("TRUNCATE TABLE feedback");
        $this->pdo->exec("TRUNCATE TABLE sessione");

        // Riabilita i vincoli di chiave esterna
        $this->pdo->exec("SET foreign_key_checks = 1");

        $this->pdo = null;
    }
}



