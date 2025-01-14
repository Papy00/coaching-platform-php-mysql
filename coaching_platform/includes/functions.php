<?php
// functions.php
include('db.php');  // Includi la connessione al database

// Funzione per verificare se l'utente è loggato
function is_logged_in() {
    return isset($_SESSION['id_utente']);
}

// Funzione per ottenere il tipo di utente
function get_user_type($user_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT tipo_utente FROM utente WHERE id_utente = :id_utente");
        $stmt->bindParam(':id_utente', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ? $user['tipo_utente'] : null;
    } catch (PDOException $e) {
        return null;  // Puoi gestire l'errore come preferisci
    }
}

// Funzione per ottenere il nome completo di un utente
function get_full_name($user_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT nome, cognome FROM utente WHERE id_utente = :id_utente");
        $stmt->bindParam(':id_utente', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        return $user ? $user['nome'] . ' ' . $user['cognome'] : null;
    } catch (PDOException $e) {
        return null;  // Puoi gestire l'errore come preferisci
    }
}

// Funzione per inviare un messaggio tra utenti
function send_message($sender_id, $receiver_id, $message) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, created_at, status) 
                               VALUES (:sender_id, :receiver_id, :message, NOW(), 'unread')");
        $stmt->bindParam(':sender_id', $sender_id, PDO::PARAM_INT);
        $stmt->bindParam(':receiver_id', $receiver_id, PDO::PARAM_INT);
        $stmt->bindParam(':message', $message, PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore (opzionale)
    }
}

// Funzione per ottenere tutti i messaggi di un utente
function get_messages($user_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT m.id, m.sender_id, m.message, m.created_at, m.status, u.nome, u.cognome 
                               FROM messages m
                               JOIN utente u ON m.sender_id = u.id_utente
                               WHERE m.receiver_id = :user_id ORDER BY m.created_at DESC");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];  // Puoi gestire l'errore come preferisci
    }
}

// Funzione per aggiornare lo stato del messaggio (mark as read)
function mark_message_as_read($message_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("UPDATE messages SET status = 'read' WHERE id = :message_id");
        $stmt->bindParam(':message_id', $message_id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}

// Funzione per prenotare una sessione
function book_session($session_id, $user_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("UPDATE sessione SET id_cliente = :user_id, stato = 'prenotata' WHERE id_sessione = :session_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}

// Funzione per ottenere le sessioni disponibili
function get_available_sessions() {
    global $conn;
    try {
        $stmt = $conn->query("SELECT * FROM sessione WHERE stato = 'disponibile'");
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];  // Gestione dell'errore
    }
}

// Funzione per inserire un feedback dopo una sessione
function insert_feedback($session_id, $client_id, $feedback_text) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO feedback (id_sessione, id_cliente, testo_feedback, data_feedback) 
                               VALUES (:session_id, :client_id, :feedback_text, NOW())");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->bindParam(':client_id', $client_id, PDO::PARAM_INT);
        $stmt->bindParam(':feedback_text', $feedback_text, PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}

// Funzione per ottenere i feedback di una sessione
function get_feedback_for_session($session_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT f.testo_feedback, f.data_feedback, u.nome, u.cognome 
                               FROM feedback f
                               JOIN utente u ON f.id_cliente = u.id_utente
                               WHERE f.id_sessione = :session_id");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];  // Gestione dell'errore
    }
}

// Funzione per calcolare la valutazione (rating) media di una sessione
function get_session_rating($session_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT AVG(rating) AS average_rating 
                               FROM recensione 
                               WHERE id_sessione = :session_id");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();
        $rating = $stmt->fetch(PDO::FETCH_ASSOC);
        return $rating ? round($rating['average_rating'], 1) : null;
    } catch (PDOException $e) {
        return null;  // Gestione dell'errore
    }
}

// Funzione per inserire una recensione per una sessione
function insert_review($session_id, $client_id, $rating, $comment) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO recensione (id_sessione, id_cliente, rating, commento) 
                               VALUES (:session_id, :client_id, :rating, :comment)");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->bindParam(':client_id', $client_id, PDO::PARAM_INT);
        $stmt->bindParam(':rating', $rating, PDO::PARAM_INT);
        $stmt->bindParam(':comment', $comment, PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}

// Funzione per ottenere le sessioni prenotate da un cliente
function get_booked_sessions($user_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT s.id_sessione, s.data_ora, s.stato, c.nome AS coach_nome, c.cognome AS coach_cognome
                               FROM sessione s
                               JOIN utente c ON s.id_coach_mentor = c.id_utente
                               WHERE s.id_cliente = :user_id");
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        return [];  // Gestione dell'errore
    }
}

// Funzione per iniziare una videochiamata
function start_video_call($session_id, $video_link) {
    global $conn;
    try {
        $stmt = $conn->prepare("INSERT INTO videochiamata (id_sessione, link_videochiamata, stato, durata, data_inizio)
                               VALUES (:session_id, :video_link, 'in corso', 0, NOW())");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->bindParam(':video_link', $video_link, PDO::PARAM_STR);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}

// Funzione per ottenere il link della videochiamata di una sessione
function get_video_call_link($session_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("SELECT link_videochiamata FROM videochiamata WHERE id_sessione = :session_id AND stato = 'in corso'");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();
        $video_call = $stmt->fetch(PDO::FETCH_ASSOC);
        return $video_call ? $video_call['link_videochiamata'] : null;
    } catch (PDOException $e) {
        return null;  // Gestione dell'errore
    }
}

// Funzione per aggiornare la durata della videochiamata al termine
function end_video_call($session_id) {
    global $conn;
    try {
        $stmt = $conn->prepare("UPDATE videochiamata SET stato = 'terminata', durata = TIMESTAMPDIFF(SECOND, data_inizio, NOW()) WHERE id_sessione = :session_id AND stato = 'in corso'");
        $stmt->bindParam(':session_id', $session_id, PDO::PARAM_INT);
        $stmt->execute();
    } catch (PDOException $e) {
        // Gestione dell'errore
    }
}
?>
