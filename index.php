<?php get_header(); ?>
<section class="page-content">
    <div class="container">
        <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
            <h1><?php the_title(); ?></h1>
            <?php the_content(); ?>
        <?php endwhile; else : ?>
            <h1>Stránka nenalezena</h1>
            <a href="<?php echo esc_url(home_url('/')); ?>">Zpět na hlavní stránku</a>
        <?php endif; ?>
    </div>
</section>
<?php get_footer(); ?>
