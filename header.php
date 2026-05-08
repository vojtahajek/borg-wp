<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<?php
$poptavka_url = (is_front_page() || is_singular('bo_product') || is_page_template('page-kontakt.php'))
    ? '#poptavka'
    : esc_url(home_url('/#poptavka'));
?>

<header class="site-header fixed top-0 left-0 right-0 z-[60] py-4 md:py-5 transition-all duration-300
               <?php if (!is_front_page() && !is_singular('bo_product')) echo 'bg-bo-black'; ?>"
        id="site-header">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16 flex items-center justify-between">

        <?php if (has_custom_logo()) : ?>
            <div class="site-logo z-[60]">
                <?php the_custom_logo(); ?>
            </div>
        <?php else : ?>
            <a href="<?php echo esc_url(home_url('/')); ?>" class="site-logo z-[60]">
                <span class="text-[11px] md:text-xs font-medium tracking-[0.2em] uppercase text-white">BORG & OVERSTRÖM</span>
            </a>
        <?php endif; ?>

        <!-- Hamburger -->
        <button class="menu-toggle flex flex-col gap-[5px] p-2 z-[60] md:hidden" id="menu-toggle"
                aria-label="Otevřít menu" aria-expanded="false">
            <span class="block w-6 h-[1.5px] bg-white transition-transform duration-300 origin-center"></span>
            <span class="block w-6 h-[1.5px] bg-white transition-opacity duration-150"></span>
            <span class="block w-6 h-[1.5px] bg-white transition-transform duration-300 origin-center"></span>
        </button>

        <!-- Desktop navigace -->
        <nav class="main-nav hidden md:flex items-center gap-8" id="main-nav">
            <a href="<?php echo esc_url(home_url('/produkty')); ?>" class="text-sm font-light tracking-wide text-white/60 hover:text-white transition-colors">Produkty</a>
            <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="text-sm font-light tracking-wide text-white/60 hover:text-white transition-colors">Kontakt</a>
            <a href="<?php echo $poptavka_url; ?>" class="btn-primary !py-2 !px-5 !text-sm">Nezávazná poptávka</a>
        </nav>

    </div>
</header>

<!-- Mobilní menu -->
<div class="mobile-menu fixed inset-0 z-50 bg-bo-black flex flex-col items-center justify-center gap-8
            opacity-0 invisible transition-all duration-300" id="mobile-menu" aria-hidden="true">
    <a href="<?php echo esc_url(home_url('/produkty')); ?>" class="text-2xl md:text-3xl font-light text-white hover:text-white/70 transition-colors">Produkty</a>
    <a href="<?php echo esc_url(home_url('/kontakt')); ?>" class="text-2xl md:text-3xl font-light text-white hover:text-white/70 transition-colors">Kontakt</a>
    <a href="<?php echo $poptavka_url; ?>" class="btn-primary mt-4">Nezávazná poptávka</a>
</div>

<main id="main-content">