<?php
/**
 * Main Index Template
 * @package Johan_Developer_Starter
 */

get_header();
?>

<section class="blog-section section">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">// Blog</span>
            <h1 class="section-title">Artículos & <span class="text-gradient">Recursos</span></h1>
            <p class="section-description">Pensamientos sobre desarrollo, IA, tecnología y emprendimiento</p>
        </div>
        
        <?php if (have_posts()) : ?>
            <div class="posts-grid">
                <?php while (have_posts()) : the_post(); ?>
                    <article <?php post_class('post-card'); ?>>
                        <?php if (has_post_thumbnail()) : ?>
                            <a href="<?php the_permalink(); ?>" class="post-thumbnail">
                                <?php the_post_thumbnail('johan-card'); ?>
                            </a>
                        <?php else : ?>
                            <a href="<?php the_permalink(); ?>" class="post-thumbnail post-thumbnail-placeholder">
                                <span class="placeholder-icon">&lt;/&gt;</span>
                            </a>
                        <?php endif; ?>
                        
                        <div class="post-content">
                            <div class="post-meta">
                                <span class="post-date"><?php echo get_the_date('d M Y'); ?></span>
                                <?php
                                $categories = get_the_category();
                                if ($categories) :
                                    echo '<span class="post-category">' . esc_html($categories[0]->name) . '</span>';
                                endif;
                                ?>
                            </div>
                            
                            <h2 class="post-title">
                                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>
                            
                            <p class="post-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 20); ?></p>
                            
                            <a href="<?php the_permalink(); ?>" class="post-link">
                                Leer más
                                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                    <path d="M5 12h14M12 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </article>
                <?php endwhile; ?>
            </div>
            
            <div class="pagination">
                <?php
                the_posts_pagination([
                    'mid_size' => 2,
                    'prev_text' => '&larr; Anterior',
                    'next_text' => 'Siguiente &rarr;',
                ]);
                ?>
            </div>
            
        <?php else : ?>
            <div class="no-posts">
                <h2>No hay artículos todavía</h2>
                <p>Pronto compartiré contenido sobre desarrollo, IA y tecnología.</p>
                <a href="<?php echo esc_url(home_url('/')); ?>" class="btn btn-primary">Volver al inicio</a>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php get_footer(); ?>
