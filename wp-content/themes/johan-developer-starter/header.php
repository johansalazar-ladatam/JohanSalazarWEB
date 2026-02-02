<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Johan Salazar - Desarrollador, Consultor de IA y CEO de LADATAM">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="logo">
            &lt;Johan/&gt;
        </a>
        
        <button class="mobile-menu-toggle" aria-label="Abrir menú" aria-expanded="false">
            <span class="hamburger"></span>
        </button>
        
        <nav class="main-nav" id="main-nav" role="navigation">
            <?php
            wp_nav_menu([
                'theme_location' => 'primary',
                'container' => false,
                'menu_class' => 'nav-menu',
                'fallback_cb' => 'johan_fallback_menu',
            ]);
            ?>
        </nav>
    </div>
</header>

<main id="main-content">

<?php
/**
 * Fallback Menu
 */
function johan_fallback_menu() {
    echo '<ul class="nav-menu">';
    echo '<li><a href="' . esc_url(home_url('/')) . '">Inicio</a></li>';
    echo '<li><a href="' . esc_url(home_url('/sobre-mi/')) . '">Sobre Mí</a></li>';
    echo '<li><a href="' . esc_url(home_url('/proyectos/')) . '">Proyectos</a></li>';
    echo '<li><a href="https://ladatam.com" target="_blank" rel="noopener">LADATAM</a></li>';
    echo '<li><a href="' . esc_url(home_url('/contacto/')) . '" class="btn btn-primary">Contacto</a></li>';
    echo '</ul>';
}
?>
