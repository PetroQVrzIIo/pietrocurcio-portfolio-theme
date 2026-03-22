<?php
/*
Template Name: Chi Sono
*/
get_header();
?>

<!-- Terminale Chat - Profilo Professionale -->
<div class="terminal-container">
    <!-- Title Bar - Windows Style -->
    <div class="terminal-titlebar">
        <div class="terminal-titlebar-left">
            <div class="terminal-icon">PC</div>
            <span class="terminal-title">Benvenuti nel mio sito</span>
        </div>
        <div class="terminal-controls">
            <button class="terminal-btn terminal-btn-minimize" aria-label="Minimize"></button>
            <button class="terminal-btn terminal-btn-maximize" aria-label="Maximize"></button>
            <button class="terminal-btn terminal-btn-close" aria-label="Close"></button>
        </div>
    </div>
    
    <!-- Terminal Content -->
    <div class="terminal-content">
        
        <!-- Messaggio 1 -->
        <div class="terminal-message" id="message-1">
            <span class="typing-text" data-text="Sviluppatore web con focus su WordPress, in grado di lavorare sia front-end che back-end con il codice e con l'ecosistema professionale del CMS."></span>
        </div>
        
        <!-- Messaggio 2 -->
        <div class="terminal-message" id="message-2">
            <span class="typing-text" data-text="Competente in progettazione applicazioni e manutenzione di siti web: SEO e indicizzazione, redirect e tracciamenti, gestione campagne ads, creazione contenuti con editing foto e video."></span>
        </div>
        
        <!-- Messaggio 3 -->
        <div class="terminal-message" id="message-3">
            <span class="typing-text" data-text="Appassionato di tech a 360°: con i droni volo, con la stampa 3D creo, l'intelligenza artificiale mi guida nel lavoro."></span>
        </div>
        
        <!-- Messaggio 4 -->
        <div class="terminal-message" id="message-4">
            <span class="typing-text" data-text="Fresco delle prime esperienze nel settore e sempre in aggiornamento, cerco un'azienda solida dove crescere e vedere i risultati della mia continua formazione."></span>
        </div>
        
        <!-- Bottone Download -->
        <div class="terminal-button-container" id="button-container">
            <a href="<?php echo get_template_directory_uri(); ?>/assets/docs/Pietro Curcio CV– 2026.pdf" class="terminal-download" target="_blank">
                ⬇️ Scarica il mio CV
            </a>
        </div>
        
        <!-- Cursor -->
        <span class="terminal-cursor"></span>
        
    </div>
</div>

<!-- Script per effetto typing -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.typing-text');
    const buttonContainer = document.getElementById('button-container');
    const cursor = document.querySelector('.terminal-cursor');
    
    let currentMessage = 0;
    let currentChar = 0;
    let isTyping = false;
    
    // Ritardo iniziale prima di iniziare
    setTimeout(startTyping, 500);
    
    function startTyping() {
        if (currentMessage < messages.length) {
            isTyping = true;
            const text = messages[currentMessage].getAttribute('data-text');
            typeNextChar(text);
        } else {
            // Tutto completato, mostra il cursore blinking
            if (cursor) {
                cursor.style.animation = 'cursorBlink 1s infinite';
            }
        }
    }
    
    function typeNextChar(text) {
        if (currentChar < text.length) {
            messages[currentMessage].textContent += text.charAt(currentChar);
            currentChar++;
            
            // Velocità typing (puoi modificare questo valore)
            setTimeout(() => typeNextChar(text), 30);
        } else {
            // Messaggio completato
            currentMessage++;
            currentChar = 0;
            
            // Piccolo ritardo prima del prossimo messaggio
            setTimeout(startTyping, 400);
        }
    }
});
</script>

<?php get_footer(); ?>
