// validation.js

document.addEventListener('DOMContentLoaded', function () {
    // Seleziona il form e gli input della password
    const form = document.querySelector('form');
    const passwordInput = document.querySelector('input[name="password"]');
    const submitButton = document.querySelector('button[type="submit"]');
    
    // Funzione di validazione della password
    function validatePassword(password) {
        const minLength = 8; // Lunghezza minima della password
        const upperCase = /[A-Z]/; // Verifica se c'è almeno una lettera maiuscola
        const lowerCase = /[a-z]/; // Verifica se c'è almeno una lettera minuscola
        const number = /\d/; // Verifica se c'è almeno un numero
        const specialChar = /[!@#$%^&*(),.?":{}|<>]/; // Verifica se c'è un carattere speciale

        // Verifica tutte le condizioni della password
        if (password.length < minLength) {
            return "La password deve essere lunga almeno 8 caratteri.";
        }
        if (!upperCase.test(password)) {
            return "La password deve contenere almeno una lettera maiuscola.";
        }
        if (!lowerCase.test(password)) {
            return "La password deve contenere almeno una lettera minuscola.";
        }
                if (!specialChar.test(password) && !number.test(password)) {
            return "La password deve contenere almeno un carattere speciale ed un carattere alfanumerico.";
        }
        
        return true; // Se tutte le condizioni sono soddisfatte
    }

    // Aggiungi un evento per la validazione quando il form viene inviato
    form.addEventListener('submit', function (e) {
        const password = passwordInput.value;
        const validationMessage = validatePassword(password);

        if (validationMessage !== true) {
            // Se la password non è valida, impedisci l'invio del form e mostra il messaggio di errore
            e.preventDefault(); // Previeni l'invio del modulo
            alert(validationMessage); // Mostra l'errore
        }
    });
});
