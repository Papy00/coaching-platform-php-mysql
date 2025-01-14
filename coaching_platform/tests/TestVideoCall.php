<?php

use PHPUnit\Framework\TestCase;

class VideochiamataTest extends TestCase
{
    private $pdo;

    protected function setUp(): void
    {
        // Connessione al database
        $this->pdo = new PDO('mysql:host=localhost;dbname=coaching_platform', 'root', '');
        $this->pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    }

    public function testInsertVideochiamata()
    {
        // Inserimento dati nella tabella videochiamata
        $stmt = $this->pdo->prepare("INSERT INTO videochiamata (id_videochiamata, id_sessione, link_videochiamata, stato, durata, data_inizio, data_fine) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $result = $stmt->execute([
            1, // id_videochiamata
            101, // id_sessione (assicurati che questa sessione esista)
            'https://zoom.us/meeting/123456789', // link_videochiamata
            'programmata', // stato
            null, // durata
            '2024-12-11 10:00:00', // data_inizio
            null // data_fine
        ]);

        // Verifica che l'inserimento sia riuscito
        $this->assertTrue($result);

        // Recupero dati per verificare l'inserimento
        $stmt = $this->pdo->prepare("SELECT * FROM videochiamata WHERE id_videochiamata = ?");
        $stmt->execute([1]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        // Validazione dei dati inseriti
        $this->assertEquals(1, $data['id_videochiamata']);
        $this->assertEquals(101, $data['id_sessione']);
        $this->assertEquals('https://zoom.us/meeting/123456789', $data['link_videochiamata']);
        $this->assertEquals('programmata', $data['stato']);
        $this->assertNull($data['durata']);
        $this->assertEquals('2024-12-11 10:00:00', $data['data_inizio']);
        $this->assertNull($data['data_fine']);
    }

    public function testUpdateVideochiamata()
    {
        // Inserimento di un videochiamata per il test di aggiornamento
        $stmt = $this->pdo->prepare("INSERT INTO videochiamata (id_videochiamata, id_sessione, link_videochiamata, stato, durata, data_inizio, data_fine) VALUES (?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([
            2, // id_videochiamata
            102, // id_sessione
            'https://zoom.us/meeting/987654321', // link_videochiamata
            'in_corso', // stato
            60, // durata
            '2024-12-11 10:15:00', // data_inizio
            '2024-12-11 11:15:00' // data_fine
        ]);

        // Verifica che l'inserimento sia riuscito
        $stmt = $this->pdo->prepare("SELECT * FROM videochiamata WHERE id_videochiamata = ?");
        $stmt->execute([2]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        $this->assertEquals('in_corso', $data['stato']);
        $this->assertEquals(60, $data['durata']);

        // Aggiorna lo stato e la durata della videochiamata
        $stmt = $this->pdo->prepare("UPDATE videochiamata SET stato = ?, durata = ? WHERE id_videochiamata = ?");
        $stmt->execute(['completata', 90, 2]);

        // Verifica l'aggiornamento
        $stmt = $this->pdo->prepare("SELECT stato, durata FROM videochiamata WHERE id_videochiamata = ?");
        $stmt->execute([2]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);

        $this->assertEquals('completata', $data['stato']);
        $this->assertEquals(90, $data['durata']);
    }

    protected function tearDown(): void
    {
        // Disabilita i vincoli di foreign key
        $this->pdo->exec("SET foreign_key_checks = 0");

        // Pulizia del database dopo i test
        $this->pdo->exec("TRUNCATE TABLE videochiamata");

        // Riabilita i vincoli di foreign key
        $this->pdo->exec("SET foreign_key_checks = 1");

        // Rilascia la connessione
        $this->pdo = null;
    }
}
