<!-- Footer - MATRIX STYLE -->
<footer class="bg-matrix-card py-4 mt-auto">

 <!-- SOCIAL FOOTER -->
    <div class="d-flex justify-content-center fs-2 gap-3 mt-5">
<a href="https://x.com/techpeterpan?s=21" target="_blank" rel="noopener">
    <i class="fab fa-x-twitter"></i>
</a>
        <a href="https://www.linkedin.com/in/pietro-curcio-671b59252" target="_blank"><i class="bi bi-linkedin"></i></a>
        <a href="https://github.com/PetroQVrzIIo" target="_blank"><i class="bi bi-github"></i></a>
        <a href="https://instagram.com/techpeterpan" target="_blank"><i class="bi bi-instagram"></i></a>
        <a href="https://www.facebook.com/techpeterpan/"><i class="bi bi-facebook"></i></a>
<a href="https://www.youtube.com/@techpeterpan" target="_blank"><i class="bi bi-youtube"></i></a>
    </div>

    <div class="container px-3 px-md-5">
        <div class="d-flex flex-wrap justify-content-between align-items-center py-4">
            <div class="pe-4">
                <div class="small">Copyright &copy; <?php echo date('Y'); ?> Pietro Curcio</div>
            </div>
            
            <div class="flex-grow-1 text-center px-md-4 my-3 my-md-0">
                <div class="d-flex justify-content-center gap-3">
                    <a class="small p-2 footer-link" href="#!">Privacy</a>
                    <span class="footer-separator">•</span>
                    <a class="small p-2 footer-link" href="#!">Terms</a>
                    <span class="footer-separator">•</span>
                    <a class="small p-2 footer-link" href="#!">Contact</a>
                </div>
            </div>
            
            <div class="ps-4">
                <a href="https://wordpress.org/" target="_blank" rel="noopener" class="d-flex align-items-center">
                    <img src="https://s.w.org/about/images/logos/wordpress-logo-notext-rgb.png" 
                         alt="Powered by WordPress" 
                         style="height:24px;vertical-align:middle;margin-right:6px;">
                    <span style="font-weight:600;color:#21759b;vertical-align:middle;">Powered by WordPress</span>
                </a>
            </div>
        </div>
    </div>
    <?php wp_footer(); ?> <!-- Punto di inezione per script -->

<!-- MATRIX RAIN EFFECT - Solo nel content (esclude navbar e footer) -->
<canvas id="matrix-rain" style="position:fixed;top:70px;left:0;width:100%;height:calc(100% - 70px);z-index:-1;pointer-events:none;opacity:0.15;"></canvas>
<script>
(function() {
    const canvas = document.getElementById('matrix-rain');
    const ctx = canvas.getContext('2d');
    
    canvas.width = window.innerWidth;
    canvas.height = window.innerHeight;
    
    const katakana = 'アァカサタナハマヤャラワガザダバパイィキシチニヒミリヰギジヂビピウゥクスツヌフムユュルグズブヅプエェケセテネヘメレヱゲゼデベペオォコソトノホモヨョロヲゴゾドボポヴッン';
    const latin = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
    const nums = '0123456789';
    const alphabet = katakana + latin + nums;
    
    const fontSize = 16;
    const columns = canvas.width / fontSize;
    const drops = [];
    
    for(let x = 0; x < columns; x++) {
        drops[x] = 1;
    }
    
    function draw() {
        ctx.fillStyle = 'rgba(0, 0, 0, 0.05)';
        ctx.fillRect(0, 0, canvas.width, canvas.height);
        
        ctx.fillStyle = '#0F0';
        ctx.font = fontSize + 'px monospace';
        
        for(let i = 0; i < drops.length; i++) {
            const text = alphabet.charAt(Math.floor(Math.random() * alphabet.length));
            ctx.fillStyle = '#0F0';
            ctx.fillText(text, i * fontSize, drops[i] * fontSize);
            
            if(drops[i] * fontSize > canvas.height && Math.random() > 0.975) {
                drops[i] = 0;
            }
            drops[i]++;
        }
    }
    
    setInterval(draw, 33);
    
    window.addEventListener('resize', () => {
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;
    });
})();
</script>

<!-- Swiper.js CDN -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css"/>
<script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>

<!-- GSAP CDN (opzionale) -->
<script src="https://cdn.jsdelivr.net/npm/gsap@3/dist/gsap.min.js"></script>
</footer>
</body>
</html>