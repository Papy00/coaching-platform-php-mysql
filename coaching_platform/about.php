<?php
// Inclusione della testata, se necessario
include('includes/header.php');
?>

<!DOCTYPE html>
<html lang="it">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About - Coaching Platform</title>
    <link rel="stylesheet" href="css/styles.css"> <!-- Collega il tuo file CSS -->
</head>

<body>
    <div class="container">
        <header>
            <h1>Benvenuti nella Coaching Platform</h1>
            <p>Una piattaforma che mette in contatto coach e mentor con chi cerca guida e supporto professionale o personale.</p>
        </header>

        <section class="about-section">
            <h2>Informazioni sul Progetto</h2>
            <p>
                La Coaching Platform è un'applicazione web innovativa creata per mettere in relazione coach, mentor e coloro che
                cercano un supporto professionale o personale. Attraverso questa piattaforma, gli utenti possono cercare coach
                specializzati, prenotare sessioni di consulenza, ricevere feedback e recensioni, e gestire sessioni di videochiamata
                direttamente sulla piattaforma.
            </p>
            <p>
                I coach e mentor possono gestire il proprio profilo, aggiornare le proprie disponibilità, tariffe e specializzazioni,
                e rispondere ai messaggi dei clienti. I clienti, d'altra parte, possono valutare i coach, fornire feedback sulle sessioni
                e visualizzare recensioni per aiutare nella scelta del coach giusto.
            </p>
            <p>
                L'applicazione è progettata per essere facile da usare, sicura e per soddisfare le esigenze di chi cerca una guida esperta
                in vari settori, dal coaching professionale alla consulenza personale.
            </p>

            <h3>Funzionalità principali:</h3>
            <ul>
                <li><strong>Registrazione e autenticazione utenti:</strong> per coach/mentor e clienti.</li>
                <li><strong>Ricerca e prenotazione sessioni:</strong> gli utenti possono cercare coach in base a specializzazione, tariffe e disponibilità.</li>
                <li><strong>Feedback e recensioni:</strong> i clienti possono lasciare recensioni e valutazioni sui coach.</li>
                <li><strong>Videochiamate integrate:</strong> possibilità di fare sessioni di consulenza online attraverso videochiamate.</li>
            </ul>
        </section>

        <section class="team-section">
            <h2>Il Team</h2>
            <p>
                Il progetto è stato creato da un gruppo di sviluppatori con l'intento di migliorare la connessione tra coach/mentor e
                persone che necessitano di supporto. Siamo appassionati di tecnologia e crediamo che una piattaforma come questa possa
                fare una grande differenza nel settore del coaching e della consulenza.
            </p>
        </section>
    </div>

    <?php
    // Inclusione del footer
    include('includes/footer.php');
    ?>
</body>

</html>
