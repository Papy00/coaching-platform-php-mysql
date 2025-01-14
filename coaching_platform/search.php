<?php
session_start();
include('includes/db.php');
include('includes/functions.php');

// Verifica se l'utente è loggato
if (!is_logged_in()) {
    header("Location: login.php");
    exit();
}

$search_query = $_GET['search'] ?? '';

// Prepara la query di ricerca, unendo anche la tabella coach_mentor
$query = "
    SELECT u.id_utente, u.nome, u.cognome, cm.descrizione, cm.esperienza, cm.tariffe, cm.disponibilita, cm.foto, cm.specializzazione
    FROM utente u
    LEFT JOIN coach_mentor cm ON u.id_utente = cm.id_utente
    WHERE u.nome LIKE ? OR u.cognome LIKE ? OR cm.specializzazione LIKE ?
";

// Esegui la query con i parametri passati
$search_param = '%' . $search_query . '%';
$stmt = $conn->prepare($query);
$stmt->execute([$search_param, $search_param, $search_param]);

// Recupera i risultati
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ricerca Utenti</title>
    <link rel="stylesheet" href="css/search.css">
    <!-- Link a Bootstrap per migliorare il design -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-KyZXEJxv4r6p+8BE56PSp4dHEyjc5R7S9R8f1l0jmXaANRiHzEzX+68M4zqkeI0B" crossorigin="anonymous">
</head>
<body>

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
                    <li class="nav-item"><a class="nav-link text-white" href="dashboard.php">Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link text-white" href="logout.php">Logout</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>

<main>
    <div class="container py-5">
        <h1 class="text-center mb-4">Risultati della Ricerca</h1>

        <!-- Form di ricerca -->
        <form method="GET" action="search.php" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" id="search" class="form-control" value="<?php echo htmlspecialchars($search_query); ?>" placeholder="Cerca per nome, cognome o specializzazione" required>
                <button class="btn btn-primary" type="submit">Cerca</button>
            </div>
        </form>

        <!-- Risultati della ricerca -->
        <?php if ($results): ?>
            <div class="list-group">
                <?php foreach ($results as $user): ?>
                    <div class="list-group-item d-flex flex-column mb-4">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo $user['foto'] ? htmlspecialchars($user['foto']) : 'default-avatar.png'; ?>" alt="Foto di <?php echo htmlspecialchars($user['nome']); ?>" class="rounded-circle" width="80">
                            <div class="ms-3">
                                <h5 class="mb-1"><?php echo htmlspecialchars($user['nome'] . ' ' . $user['cognome']); ?></h5>
                                <p><strong>Specializzazione:</strong> <?php echo htmlspecialchars($user['specializzazione']); ?></p>
                            </div>
                        </div>
                        <div class="mt-2">
                            <?php if ($user['descrizione']): ?>
                                <p><strong>Descrizione:</strong> <?php echo nl2br(htmlspecialchars($user['descrizione'])); ?></p>
                            <?php endif; ?>
                            <p><strong>Esperienza:</strong> <?php echo htmlspecialchars($user['esperienza']); ?></p>
                            <p><strong>Tariffe:</strong> <?php echo htmlspecialchars($user['tariffe']); ?></p>
                            <p><strong>Disponibilità:</strong> <?php echo htmlspecialchars($user['disponibilita']); ?></p>
                        </div>
                        <form action="prenotazione.php" method="GET">
                            <input type="hidden" name="id_coach_mentor" value="<?php echo htmlspecialchars($user['id_utente']); ?>">
                            <button type="submit" class="btn btn-success mt-2">Prenota una sessione con <?php echo htmlspecialchars($user['nome']); ?></button>
                        </form>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-warning">
                Nessun risultato trovato per la ricerca "<?php echo htmlspecialchars($search_query); ?>".
            </div>
        <?php endif; ?>
    </div>
</main>

<footer class="bg-dark text-white py-4">
    <div class="container text-center">
        <p>&copy; 2024 Coaching Platform. Tutti i diritti riservati.</p>
    </div>
</footer>

<!-- Script Bootstrap -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js" integrity="sha384-pzjw8f+ua7Kw1TIq0a6dyzI4VFx0+N2w5pblsF1FEoEDRsKEkVAY0lS6vD1gRoBz" crossorigin="anonymous"></script>

</body>
</html>