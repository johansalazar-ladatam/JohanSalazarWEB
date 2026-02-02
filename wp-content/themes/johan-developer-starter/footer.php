</main><!-- #main-content -->

<footer class="site-footer">
    <div class="container">
        <div class="footer-grid">
            <!-- Brand Column -->
            <div class="footer-brand">
                <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
                    &lt;Johan/&gt;
                </a>
                <p>Desarrollador Full Stack, Consultor de IA y CEO de LADATAM. Transformando ideas en soluciones digitales desde Latinoamérica.</p>
            </div>
            
            <!-- Navigation Column -->
            <div class="footer-nav">
                <h4>Navegación</h4>
                <ul>
                    <li><a href="<?php echo esc_url(home_url('/')); ?>">Inicio</a></li>
                    <li><a href="<?php echo esc_url(home_url('/sobre-mi/')); ?>">Sobre Mí</a></li>
                    <li><a href="<?php echo esc_url(home_url('/proyectos/')); ?>">Proyectos</a></li>
                    <li><a href="<?php echo esc_url(home_url('/blog/')); ?>">Blog</a></li>
                </ul>
            </div>
            
            <!-- Services Column -->
            <div class="footer-services">
                <h4>Servicios</h4>
                <ul>
                    <li><a href="https://ladatam.com" target="_blank" rel="noopener">LADATAM</a></li>
                    <li><a href="<?php echo esc_url(home_url('/consultoria/')); ?>">Consultoría IA</a></li>
                    <li><a href="<?php echo esc_url(home_url('/desarrollo/')); ?>">Desarrollo Web</a></li>
                    <li><a href="<?php echo esc_url(home_url('/automatizacion/')); ?>">Automatización</a></li>
                </ul>
            </div>
            
            <!-- Contact Column -->
            <div class="footer-contact">
                <h4>Contacto</h4>
                <p><a href="mailto:johan@ladatam.com">johan@ladatam.com</a></p>
                <?php johan_display_social('footer-social'); ?>
            </div>
        </div>
        
        <div class="footer-bottom">
            <p>&copy; <?php echo date('Y'); ?> Johan Salazar. Todos los derechos reservados.</p>
            <p class="footer-ladatam">
                CEO de <a href="https://ladatam.com" target="_blank" rel="noopener" class="ladatam-link">LADATAM</a> - Inteligencia Artificial para Latinoamérica
            </p>
        </div>
    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
