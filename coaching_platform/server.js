const express = require('express');
const http = require('http');
const socketIo = require('socket.io');
const cors = require('cors');  // Importa il pacchetto cors

const app = express();
const server = http.createServer(app);
const io = socketIo(server);

// Abilita CORS per tutte le richieste
app.use(cors());  // Con questo, CORS è abilitato per tutte le origini (default)

// Oppure, se vuoi abilitare CORS solo per una specifica origine (esempio localhost:8080)
// app.use(cors({
//     origin: 'http://localhost:8080'  // Cambia con l'URL del tuo client frontend
// }));

app.use(express.static('coaching_platform'));  // Serve i file statici (HTML, JS, CSS)

// Gestione delle connessioni WebSocket
io.on('connection', (socket) => {
    console.log('Un utente si è connesso:', socket.id);

    // Ascolta l'offerta da un peer e inoltrala all'altro peer
    socket.on('offer', (offer) => {
        console.log('Offerta ricevuta:', offer);
        // Invia l'offerta all'altro peer
        socket.to(offer.target).emit('offer', offer);
    });

    // Ascolta la risposta da un peer e inoltrala all'altro peer
    socket.on('answer', (answer) => {
        console.log('Risposta ricevuta:', answer);
        // Invia la risposta all'altro peer
        socket.to(answer.target).emit('answer', answer);
    });

    // Ascolta i candidati ICE e inoltrali al peer di destinazione
    socket.on('ice-candidate', (candidate) => {
        console.log('Candidato ICE ricevuto:', candidate);
        socket.to(candidate.target).emit('ice-candidate', candidate);
    });

    // Gestione della disconnessione
    socket.on('disconnect', () => {
        console.log('Un utente si è disconnesso:', socket.id);
    });
});

// Avvio del server
server.listen(3000, () => {
    console.log('Server avviato su http://localhost:3000');
});

