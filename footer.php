<footer class="site-footer">
    <div class="container footer-grid">
        
        <!-- Col 1: Brand -->
        <div class="footer-col footer-brand">
            <div class="footer-logo">MISSES <span>AT</span> NEWS</div>
            <p>Empoderando vozes femininas através da tecnologia e inovação.</p>
        </div>

        <!-- Col 2: Links 1 -->
        <div class="footer-col">
            <ul class="footer-list">
                <li><a href="<?php echo home_url('/sobre-nos'); ?>">Sobre Nós</a></li>
                <li><a href="<?php echo home_url('/expediente'); ?>">Anuncie</a></li>
                <li><a href="<?php echo home_url('/termos-de-uso'); ?>">Termos de Uso</a></li>
            </ul>
        </div>

        <!-- Col 3: Links 2 & 3 mixed in design, simplifying to one list or two -->
        <div class="footer-col">
            <ul class="footer-list">
                <li><a href="<?php echo home_url('/expediente'); ?>">Expediente</a></li>
                <li><a href="<?php echo home_url('/events'); ?>">Eventos</a></li>
            </ul>
        </div>
        
        <!-- Col 4: Links 3 (Design looks like 4 columns of text, last one social?)
             Actually design shows: 
             1: Logo+Text
             2: Sobre Nós...
             3: Contato...
             4: Bensiliário...
             5: Social Icons (Top Right?)
             Let's stick to 4 columns as per usual practice.
             Col 1: Logo
             Col 2: List 1
             Col 3: List 2
             Col 4: Social
        -->
        <div class="footer-col">
            <div class="footer-social-icons">
                <a href="https://www.instagram.com/missesatwork" target="_blank" rel="noopener" class="social-circle" title="Instagram">
                    <i class="fab fa-instagram"></i>
                </a>
                <a href="https://www.linkedin.com/company/missesatwork" target="_blank" rel="noopener" class="social-circle" title="LinkedIn">
                    <i class="fab fa-linkedin"></i>
                </a>
                <a href="https://youtube.com/@missesatwork" target="_blank" rel="noopener" class="social-circle" title="YouTube">
                    <i class="fab fa-youtube"></i>
                </a>
            </div>
        </div>

    </div>
    
    <div class="footer-bottom container">
        &copy; <?php echo date('Y'); ?> Misses At News. Todos os direitos reservados.
    </div>
</footer>
<?php wp_footer(); ?>
</body>
</html>