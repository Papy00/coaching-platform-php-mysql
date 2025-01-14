<?php
// login.php
include('includes/auth.php');
$error_message = '';  // Variabile per il messaggio di errore

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    if (login($email, $password)) {
        header("Location: dashboard.php");
        exit();
    } else {
        $error_message = "Credenziali errate!";
    }
}
?>

<!-- HTML per il login -->
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>

    <!-- Includi il file CSS login.css dalla sottocartella css -->
    <link rel="stylesheet" href="css/csslogin.css">
    <style>
        /* Stili generali */
        body {
            font-family: 'Arial', sans-serif;
            background-image: url('images/background_login.webp');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
            flex-direction: column;
        }

        /* Contenitore del modulo di login */
        form {
            background-color: white;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            margin-bottom: 20px;  /* Spazio tra il form e i link */
        }

        /* Titolo del modulo */
        form h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        /* Stile degli input */
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 15px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 16px;
            box-sizing: border-box;
        }

        /* Focalizzazione sugli input */
        input[type="email"]:focus,
        input[type="password"]:focus {
            border-color: #007bff;
            outline: none;
        }

        /* Bottone di invio */
        button {
            width: 100%;
            padding: 15px;
            background-color: #007bff;
            color: white;
            font-size: 16px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }

        /* Bottone al passaggio del mouse */
        button:hover {
            background-color: #0056b3;
        }

        /* Messaggi di errore */
        .error-message {
            color: red;
            text-align: center;
            font-size: 14px;
            margin-top: 10px;
        }

        /* Link "Hai dimenticato la password?" e "Non sei ancora registrato?" sotto il form */
        .links {
            text-align: center;
            width: 100%;
            max-width: 400px;
        }

        .links a {
            display: block;
            margin-top: 10px;
            color: red;
            text-decoration: none;
        }

        .links a:hover {
            text-decoration: underline;
        }

        /* Link per registrarsi */
        .register-link a {
            color: #28a745;
        }
    </style>
</head>
<body>

    <form action="login.php" method="POST">
        <h2>Login</h2>
        <input type="email" name="email" required placeholder="Email">
        <input type="password" name="password" required placeholder="Password">
        
        <!-- Messaggio di errore (se presente) -->
        <?php if ($error_message): ?>
            <div class="error-message"><?php echo $error_message; ?></div>
        <?php endif; ?>
        
        <button type="submit">Login</button>
    </form>

    <!-- Link per il recupero della password e la registrazione -->
    <div class="links">
        <a href="forgot_password.php">Hai dimenticato la password?</a>
        <a href="register.php">Non sei ancora registrato? Registrati</a>
    </div>

</body>
</html>