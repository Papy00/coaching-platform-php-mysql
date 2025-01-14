<?php
// manuale.php
session_start();
include('includes/db.php');
include('includes/functions.php');

// Verifica se l'utente è loggato
$is_logged_in = is_logged_in();
$user_type = $is_logged_in ? get_user_type($_SESSION['id_utente']) : null;
$user_full_name = $is_logged_in ? get_full_name($_SESSION['id_utente']) : null;
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manuale - Coaching Platform</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- Link a Bootstrap per migliorare il design -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJxv4r6p+8BE56PSp4dHEyjc5R7S9R8f1l0jmXaANRiHzEzX+68M4zqkeI0B" crossorigin="anonymous">
</head>
<body>

    <!-- Navbar -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Coaching Platform</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <!-- Link Home visibile sempre -->
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <!-- Link Chi Siamo visibile sempre -->
                        <li class="nav-item">
                            <a class="nav-link" href="about.php">Chi siamo</a>
                        </li>

                        <!-- Verifica se l'utente è loggato e mostra i rispettivi link -->
                        <?php if ($is_logged_in): ?>
                            <li class="nav-item">
                                <a class="nav-link" href="dashboard.php">Dashboard</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="logout.php">Logout</a>
                            </li>
                        <?php else: ?>
                            <!-- Se l'utente non è loggato -->
                            <li class="nav-item">
                                <a class="nav-link" href="login.php">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link" href="register.php">Registrati</a>
                            </li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container py-5">
            <h1 class="display-4 text-center">Manuale d'Uso - Coaching Platform</h1>

            <section>
                <h2>Per gli Utenti (Clienti)</h2>
                <p>Benvenuti sulla Coaching Platform! Qui puoi trovare coach e mentor qualificati per aiutarti a raggiungere i tuoi obiettivi professionali e personali. Ecco una guida su come usare la piattaforma:</p>

                <ul>
                    <li><strong>Registrazione:</strong> Crea un account gratuito per iniziare la tua ricerca di un coach o mentor.</li>
                    <li><strong>Ricerca:</strong> Puoi cercare coach/mentor per categoria, specializzazione e disponibilità, usando il filtro avanzato.</li>
                    <li><strong>Prenotazione:</strong> Una volta trovato il coach/mentor giusto, puoi prenotare una sessione direttamente dalla loro pagina del profilo.</li>
                    <li><strong>Gestione delle sessioni:</strong> Puoi visualizzare e gestire le tue sessioni programmate nella tua <a href="dashboard.php">Dashboard</a>.</li>
                    <li><strong>Feedback:</strong> Dopo ogni sessione, puoi lasciare un feedback sul coach/mentor per aiutare altri utenti a fare la scelta giusta.</li>
                    <li><strong>Videochiamata:</strong> Se il coach offre sessioni online, la piattaforma include una funzione di videochiamata integrata per facilitare l'interazione.</li>
                </ul>

                <p>Se hai domande o necessiti di assistenza, non esitare a contattarci tramite il nostro supporto.</p>
            </section>

            <section class="mt-5">
                <h2>Per i Coach/Mentor</h2>
                <p>Se sei un coach o mentor, questa sezione ti guiderà su come usare la piattaforma per offrire i tuoi servizi:</p>

                <ul>
                    <li><strong>Registrazione:</strong> Iscriviti come coach o mentor, indicando le tue competenze, esperienze e specializzazioni.</li>
                    <li><strong>Creazione del Profilo:</strong> Completa il tuo profilo con informazioni dettagliate, come la tua esperienza, tariffe e disponibilità.</li>
                    <li><strong>Gestione delle Sessioni:</strong> Una volta che un utente prenota una sessione con te, potrai visualizzare e gestire tutte le tue sessioni dalla tua <a href="dashboard.php">Dashboard</a>.</li>
                    <li><strong>Videochiamate:</strong> Offri sessioni online tramite videochiamata integrata, assicurandoti di avere una connessione stabile prima di iniziare la sessione.</li>
                    <li><strong>Valutazioni e Feedback:</strong> Dopo ogni sessione, gli utenti lasceranno un feedback sulla qualità del servizio. I feedback positivi aiutano a migliorare la tua visibilità sulla piattaforma.</li>
                    <li><strong>Promozione dei Servizi:</strong> Utilizza la piattaforma per aggiornare la tua disponibilità, tariffe e specializzazioni, in modo che gli utenti possano trovarti facilmente.</li>
                </ul>

                <p>Se hai domande o necessiti di supporto tecnico, il nostro team è a tua disposizione. Puoi contattarci attraverso il pannello di supporto nella tua dashboard.</p>
            </section>

            <!-- Link per tornare alla home -->
            <div class="text-center mt-5">
                <a href="index.php" class="btn btn-primary">Torna alla Home</a>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="bg-dark text-white py-4">
        <div class="container text-center">
            <p>&copy; 2024 Coaching Platform. Tutti i diritti riservati.</p>
            <ul class="list-inline">
                <li class="list-inline-item"><a href="privacy.php" class="text-white">Privacy</a></li>
                <li class="list-inline-item"><a href="terms.php" class="text-white">Termini e Condizioni</a></li>
            </ul>
        </div>
    </footer>

    <!-- Script Bootstrap -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0a6dyzI4VFx0+N2w5pblsF1FEoEDRsKEkVAY0lS6vD1gRoBz" crossorigin="anonymous"></script>
</body>
</html>
