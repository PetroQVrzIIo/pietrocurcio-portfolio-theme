(function ($) {
console.log('FILE JS CARICATO');

/* ============================================
   MATRIX TITLE ANIMATION
   Typewriter + Spore + Interference
   ============================================ */

const subtitleText = "La scelta giusta per il tuo progetto";

function typeWriter() {
    const subtitle = $('#heroSubtitle');
    subtitle.html('');
    subtitle.addClass('typing');
    
    let i = 0;
    
    function type() {
        if (i < subtitleText.length) {
            const span = $('<span class="char"></span>');
            
            if (subtitleText[i] === ' ') {
                span.html('&nbsp;').addClass('space');
            } else {
                span.text(subtitleText[i]);
            }
            
            subtitle.append(span);
            setTimeout(function() {
                span.addClass('visible');
            }, 10);
            
            i++;
            setTimeout(type, 25 + Math.random() * 30);
        } else {
            setTimeout(function() {
                subtitle.removeClass('typing');
                startSporeAnimation();
            }, 300);
        }
    }
    
    type();
}

function createSpores() {
    const layer = $('#sporeLayer');
    layer.empty();
    
    // Crea 60 spore che convergono al centro
    for (let i = 0; i < 60; i++) {
        const spore = $('<div class="spore"></div>');
        
        // Posizione iniziale casuale attorno
        const angle = Math.random() * Math.PI * 2;
        const distance = 200 + Math.random() * 200;
        const startX = Math.cos(angle) * distance;
        const startY = Math.sin(angle) * distance;
        
        spore.css({
            '--start-x': startX + 'px',
            '--start-y': startY + 'px',
            'left': '50%',
            'top': '50%'
        });
        
        layer.append(spore);
        
        setTimeout(function() {
            spore.addClass('active');
        }, 100 + Math.random() * 500);
    }
}

function startSporeAnimation() {
    const title = $('#heroTitle');
    const interference = $('#heroInterference');
    const scanLine = $('#scanLine');
    
    // Crea spore
    createSpores();
    
    // Attiva interferenze durante l'arrivo
    interference.addClass('active');
    
    // Mostra titolo con delay
    setTimeout(function() {
        title.addClass('active');
    }, 800);
    
    // Stabilizza dopo arrivo spore
    setTimeout(function() {
        interference.removeClass('active');
        scanLine.addClass('active');
    }, 1600);
    
    // Pulisci spore
    setTimeout(function() {
        $('#sporeLayer').empty();
    }, 2000);
    
    // Attiva i bottoni dopo che l'animazione è completa
    $('.hero-buttons').addClass('visible');
}

function startHeroAnimation() {
    const subtitle = $('#heroSubtitle');
    const title = $('#heroTitle');
    const interference = $('#heroInterference');
    const scanLine = $('#scanLine');
    
    // Reset - svuota il subtitle per evitare flash di contenuto
    subtitle.html('');
    subtitle.removeClass('typing');
    title.removeClass('active');
    interference.removeClass('active');
    scanLine.removeClass('active');
    $('#sporeLayer').empty();
    $('.hero-buttons').removeClass('visible');
    
    // Delay maggiore per assicurare che il CSS nasconda tutto prima del typewriter
    setTimeout(function() {
        // Ricarica il testo solo quando pronto per l'animazione
        subtitle.html(subtitleText);
        typeWriter();
    }, 100);
}

// Avvia animazione quando il documento è pronto
$(document).ready(function() {
    startHeroAnimation();
});

})(jQuery);
