<?php
/**
 * Template Name: Página de Inicio
 * Template Post Type: page
 * 
 * @package Johan_Developer_Starter
 */

get_header();
?>

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-glow"></div>
    </div>
    
    <div class="container">
        <div class="hero-content">
            <span class="hero-badge">
                <span class="badge-dot"></span>
                Disponible para proyectos
            </span>
            
            <h1 class="hero-title">
                <span class="hero-hello">Hola, soy</span>
                <span class="hero-name text-gradient">Johan Salazar</span>
            </h1>
            
            <p class="hero-roles">
                <span class="role">Desarrollador</span>
                <span class="role-separator">//</span>
                <span class="role">Consultor IA</span>
                <span class="role-separator">//</span>
                <span class="role">CEO de LADATAM</span>
            </p>
            
            <p class="hero-description">
                Transformo ideas en soluciones digitales. Especializado en desarrollo web, 
                automatización con IA y consultoría tecnológica para empresas en Latinoamérica.
            </p>
            
            <div class="hero-cta">
                <a href="<?php echo esc_url(home_url('/proyectos/')); ?>" class="btn btn-primary">
                    Ver Proyectos
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M5 12h14M12 5l7 7-7 7"/>
                    </svg>
                </a>
                <a href="<?php echo esc_url(home_url('/contacto/')); ?>" class="btn btn-secondary">
                    Contactar
                </a>
            </div>
            
            <?php johan_display_social('hero-social'); ?>
        </div>
    </div>
    
    <div class="hero-scroll">
        <span>Scroll</span>
        <div class="scroll-line"></div>
    </div>
</section>

<!-- Services Section -->
<section class="services section" id="servicios">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">// Servicios</span>
            <h2 class="section-title">Lo que <span class="text-gradient">hago</span></h2>
            <p class="section-description">Soluciones tecnológicas integrales para llevar tu negocio al siguiente nivel</p>
        </div>
        
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                    </svg>
                </div>
                <h3>Desarrollo Web</h3>
                <p>Sitios web y aplicaciones modernas, rápidas y optimizadas. WordPress, React, Node.js y más.</p>
                <ul class="service-tags">
                    <li>WordPress</li>
                    <li>React</li>
                    <li>Node.js</li>
                </ul>
            </div>
            
            <div class="service-card featured">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2a2 2 0 012 2c0 .74-.4 1.39-1 1.73V7h1a7 7 0 017 7h1a1 1 0 011 1v3a1 1 0 01-1 1h-1a7 7 0 01-14 0H5a1 1 0 01-1-1v-3a1 1 0 011-1h1a7 7 0 017-7h1V5.73c-.6-.34-1-.99-1-1.73a2 2 0 012-2z"/>
                    </svg>
                </div>
                <span class="featured-badge">Especialidad</span>
                <h3>Consultoría IA</h3>
                <p>Implementación de soluciones de inteligencia artificial para automatizar y optimizar procesos empresariales.</p>
                <ul class="service-tags">
                    <li>ChatGPT</li>
                    <li>Automatización</li>
                    <li>Machine Learning</li>
                </ul>
            </div>
            
            <div class="service-card">
                <div class="service-icon">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                        <path d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3>Automatización</h3>
                <p>Flujos de trabajo automatizados que ahorran tiempo y eliminan tareas repetitivas en tu negocio.</p>
                <ul class="service-tags">
                    <li>n8n</li>
                    <li>Make</li>
                    <li>APIs</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- LADATAM Section -->
<section class="ladatam-section section">
    <div class="container">
        <div class="ladatam-card">
            <div class="ladatam-content">
                <span class="ladatam-badge">Mi Empresa</span>
                <h2 class="ladatam-title">
                    <span class="text-gradient">LADATAM</span>
                </h2>
                <p class="ladatam-tagline">Inteligencia Artificial para Latinoamérica</p>
                <p class="ladatam-description">
                    Como CEO y fundador de LADATAM, lidero un equipo dedicado a democratizar 
                    la inteligencia artificial en Latinoamérica. Ayudamos a empresas a implementar 
                    soluciones de IA que transforman sus operaciones.
                </p>
                <div class="ladatam-stats">
                    <div class="stat">
                        <span class="stat-number">50+</span>
                        <span class="stat-label">Proyectos</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">10+</span>
                        <span class="stat-label">Países</span>
                    </div>
                    <div class="stat">
                        <span class="stat-number">100%</span>
                        <span class="stat-label">Compromiso</span>
                    </div>
                </div>
                <a href="https://ladatam.com" target="_blank" rel="noopener" class="btn btn-primary">
                    Visitar LADATAM
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M18 13v6a2 2 0 01-2 2H5a2 2 0 01-2-2V8a2 2 0 012-2h6M15 3h6v6M10 14L21 3"/>
                    </svg>
                </a>
            </div>
            <div class="ladatam-visual">
                <div class="ladatam-logo-wrapper">
                    <span class="ladatam-logo">LADATAM</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section section">
    <div class="container">
        <div class="cta-content">
            <h2 class="cta-title">¿Tienes un proyecto en mente?</h2>
            <p class="cta-description">Hablemos sobre cómo puedo ayudarte a hacerlo realidad con tecnología de vanguardia.</p>
            <a href="<?php echo esc_url(home_url('/contacto/')); ?>" class="btn btn-primary btn-large">
                Iniciar Conversación
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="M5 12h14M12 5l7 7-7 7"/>
                </svg>
            </a>
        </div>
    </div>
</section>

<?php get_footer(); ?>
