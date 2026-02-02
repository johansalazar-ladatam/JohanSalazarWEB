<?php
/**
 * Page Template
 * @package Johan_Developer_Starter
 */

get_header();
?>

<article <?php post_class('page-content'); ?>>
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
        
        <header class="page-header">
            <div class="container container-narrow">
                <h1 class="page-title"><?php the_title(); ?></h1>
            </div>
        </header>
        
        <div class="page-body">
            <div class="container container-narrow">
                <?php the_content(); ?>
            </div>
        </div>
        
    <?php endwhile; endif; ?>
</article>

<?php get_footer(); ?>
