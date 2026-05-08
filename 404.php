<?php
/**
 * Chybová stránka 404
 * @package BorgCZ
 */
get_header();
?>

<section class="bg-bo-black min-h-screen flex items-center justify-center pt-20">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16 text-center">
        <p class="text-[120px] md:text-[200px] lg:text-[280px] font-light leading-none text-white/5 select-none">
            404
        </p>
        <h1 class="text-3xl md:text-5xl lg:text-7xl font-light tracking-tight -mt-10 md:-mt-16 mb-4 md:mb-6">
            Stránka nenalezena
        </h1>
        <p class="text-sm md:text-base font-light text-white/50 leading-relaxed max-w-md mx-auto mb-8 md:mb-10">
            Omlouváme se, požadovaná stránka neexistuje nebo byla přesunuta.
        </p>
        <a href="<?php echo esc_url(home_url('/')); ?>" class="btn-primary">
            Zpět na hlavní stránku
        </a>
    </div>
</section>

<?php get_footer(); ?>