<?php
/**
 * Single Post Template
 * @package Johan_Developer_Starter
 */

get_header();
?>

<article <?php post_class('single-post'); ?>>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <header class="post-header">
            <div class="container container-narrow">
                <div class="post-meta">
                    <span class="post-date"><?php echo get_the_date('d M Y'); ?></span>
                    <?php
                    $categories = get_the_category();
                    if ($categories) :
                        echo '<span class="post-category">' . esc_html($categories[0]->name) . '</span>';
                    endif;
                    ?>
                    <span class="post-reading-time"><?php echo johan_reading_time(); ?> min de lectura</span>
                </div>
                
                <h1 class="post-title"><?php the_title(); ?></h1>
                
                <?php if (has_excerpt()) : ?>
                    <p class="post-excerpt"><?php the_excerpt(); ?></p>
                <?php endif; ?>
            </div>
        </header>
        
        <?php if (has_post_thumbnail()) : ?>
            <div class="post-featured-image">
                <div class="container">
                    <?php the_post_thumbnail('johan-hero'); ?>
                </div>
            </div>
        <?php endif; ?>
        
        <div class="post-body">
            <div class="container container-narrow">
                <?php the_content(); ?>
            </div>
        </div>
        
        <footer class="post-footer">
            <div class="container container-narrow">
                <?php
                $tags = get_the_tags();
                if ($tags) :
                ?>
                    <div class="post-tags">
                        <?php foreach ($tags as $tag) : ?>
                            <a href="<?php echo get_tag_link($tag->term_id); ?>" class="tag">#<?php echo esc_html($tag->name); ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
                
                <div class="post-share">
                    <span>Compartir:</span>
                    <a href="https://twitter.com/intent/tweet?url=<?php echo urlencode(get_permalink()); ?>&text=<?php echo urlencode(get_the_title()); ?>" target="_blank" rel="noopener" class="share-link">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                            <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                        </svg>
                    </a>
                    <a href="https://www.linkedin.com/sharing/share-offsite/?url=<?php echo urlencode(get_permalink()); ?>" target="_blank" rel="noopener" class="share-link">
                        <svg viewBox="0 0 24 24" fill="currentColor" width="20" height="20">
                            <path d="M20.5 2h-17A1.5 1.5 0 002 3.5v17A1.5 1.5 0 003.5 22h17a1.5 1.5 0 001.5-1.5v-17A1.5 1.5 0 0020.5 2zM8 19H5v-9h3zM6.5 8.25A1.75 1.75 0 118.3 6.5a1.78 1.78 0 01-1.8 1.75zM19 19h-3v-4.74c0-1.42-.6-1.93-1.38-1.93A1.74 1.74 0 0013 14.19a.66.66 0 000 .14V19h-3v-9h2.9v1.3a3.11 3.11 0 012.7-1.4c1.55 0 3.36.86 3.36 3.66z"/>
                        </svg>
                    </a>
                </div>
                
                <nav class="post-navigation">
                    <?php
                    $prev = get_previous_post();
                    $next = get_next_post();
                    ?>
                    <?php if ($prev) : ?>
                        <a href="<?php echo get_permalink($prev); ?>" class="post-nav-link prev">
                            <span class="nav-label">&larr; Anterior</span>
                            <span class="nav-title"><?php echo get_the_title($prev); ?></span>
                        </a>
                    <?php endif; ?>
                    <?php if ($next) : ?>
                        <a href="<?php echo get_permalink($next); ?>" class="post-nav-link next">
                            <span class="nav-label">Siguiente &rarr;</span>
                            <span class="nav-title"><?php echo get_the_title($next); ?></span>
                        </a>
                    <?php endif; ?>
                </nav>
            </div>
        </footer>
        
    <?php endwhile; endif; ?>
</article>

<?php get_footer(); ?>

<?php
/**
 * Calculate Reading Time
 */
function johan_reading_time() {
    $content = get_post_field('post_content', get_the_ID());
    $word_count = str_word_count(strip_tags($content));
    $reading_time = ceil($word_count / 200);
    return max(1, $reading_time);
}
?>
