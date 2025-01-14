<?php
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
    <title>Coaching Platform</title>
    <link rel="stylesheet" href="css/styles.css">
    <!-- Link a Bootstrap per migliorare il design -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJxv4r6p+8BE56PSp4dHEyjc5R7S9R8f1l0jmXaANRiHzEzX+68M4zqkeI0B" crossorigin="anonymous">
</head>
<body>

    <!-- Banner informativo -->
    <div class="banner-info">
        Clicca in alto a destra per visualizzare i link!
    </div>

    <!-- Navbar -->
    <header>
        <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
            <div class="container-fluid">
                <a class="navbar-brand" href="index.php">Coaching Platform</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNav">
                    <ul class="navbar-nav ms-auto">
                        <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
                        <li class="nav-item"><a class="nav-link text-white" href="about.php">Chi siamo</a></li>

                        <?php if ($is_logged_in): ?>
                            <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
                            <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
                        <?php else: ?>
                            <li class="nav-item"><a class="nav-link text-white" href="login.php">Login</a></li>
                            <li class="nav-item"><a class="nav-link text-white" href="register.php">Registrati</a></li>
                        <?php endif; ?>
                    </ul>
                </div>
            </div>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <div class="container py-5 text-center">
            <!-- Logo -->
            <img src="images/logo.avif" alt="Logo Coaching Platform" class="img-fluid mb-4" width="300">

            <?php if ($is_logged_in): ?>
                <div>
                    <h1 class="display-4">Benvenuto <?php echo htmlspecialchars($user_full_name); ?>!</h1>
                    <p class="lead">Sei loggato come: <?php echo htmlspecialchars($user_type); ?></p>
                    <p>Accedi alla tua <a href="dashboard.php" class="btn btn-success">Dashboard</a> per gestire il tuo profilo, prenotare sessioni e altro.</p>
                </div>
            <?php else: ?>
                <div>
                    <h1 class="display-4">Benvenuto nella Coaching Platform!</h1>
                    <p class="lead">Sei alla ricerca di un coach o mentor? <a href="register.php" class="btn btn-success">Registrati</a> per iniziare.</p>
                    <p>Se hai già un account, <a href="login.php" class="btn btn-secondary">Effettua il login</a> per accedere alla tua dashboard.</p>
                    <p>Per sapere di più su di noi, visita la nostra <a href="about.php" class="btn btn-info">Pagina Chi Siamo</a>.</p>
                </div>
            <?php endif; ?>

            <!-- Testimonianze -->
            <section class="my-5">
                <h2>Le esperienze dei nostri utenti</h2>
                <div id="testimonialCarousel" class="carousel slide" data-bs-ride="carousel">
                    <div class="carousel-inner">
                        <div class="carousel-item active">
                            <blockquote class="blockquote text-center">
                                <p class="mb-0">"Questa piattaforma ha cambiato la mia carriera! Grazie al coaching, ho raggiunto nuovi traguardi." - Laura</p>
                            </blockquote>
                        </div>
                        <div class="carousel-item">
                            <blockquote class="blockquote text-center">
                                <p class="mb-0">"Il mio mentor mi ha fornito gli strumenti per crescere professionalmente e personalmente." - Marco</p>
                            </blockquote>
                        </div>
                        <div class="carousel-item">
                            <blockquote class="blockquote text-center">
                                <p class="mb-0">"Un'esperienza unica! Non pensavo che una piattaforma online potesse offrire così tanto valore." - Giulia</p>
                            </blockquote>
                        </div>
                    </div>
                    <button class="carousel-control-prev" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="prev">
                        <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Previous</span>
                    </button>
                    <button class="carousel-control-next" type="button" data-bs-target="#testimonialCarousel" data-bs-slide="next">
                        <span class="carousel-control-next-icon" aria-hidden="true"></span>
                        <span class="visually-hidden">Next</span>
                    </button>
                </div>
            </section>

            <!-- Call to Action -->
            <div class="my-5">
                <h3 class="text-primary">Non perdere tempo, inizia oggi il tuo percorso!</h3>
                <p>Unisciti a migliaia di utenti soddisfatti che stanno già migliorando la loro vita professionale e personale.</p>
                <a href="register.php" class="btn btn-danger btn-lg">Registrati ora</a>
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
