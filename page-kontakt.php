<?php
/**
 * Template Name: Kontakt
 * @package BorgCZ
 */
get_header();

$phone   = get_theme_mod('borg_phone', '+420 XXX XXX XXX');
$email   = get_theme_mod('borg_email', 'info@vodnifiltry.cz');
$company = get_theme_mod('borg_company', 'PPM-WATER SERVICE s.r.o.');
?>

<!-- Hero -->
<section class="relative h-[30vh] md:h-[40vh] min-h-[250px] md:min-h-[300px] flex items-end overflow-hidden">
    <?php if (has_post_thumbnail()) :
        the_post_thumbnail('product-hero', [
            'class' => 'absolute inset-0 w-full h-full object-cover',
            'loading' => 'eager',
        ]);
    else : ?>
        <div class="absolute inset-0 bg-bo-dark"></div>
    <?php endif; ?>
    <div class="absolute inset-0 bg-gradient-to-t from-black/70 to-black/20"></div>
    <div class="relative z-10 max-w-[1920px] mx-auto px-6 md:px-16 w-full pb-8 md:pb-12">
        <h1 class="text-3xl md:text-5xl lg:text-7xl font-light tracking-tight mb-2 md:mb-3">Kontaktujte nás</h1>
        <p class="text-sm md:text-base font-light text-white/60 max-w-md leading-relaxed">
            Máte nějaké otázky? Zodpovíme je, ať už máte jakýkoliv dotaz nebo žádost o nabídku.
        </p>
    </div>
</section>

<!-- Kontaktní informace + poptávkový formulář -->
<section class="bg-white py-12 md:py-20 lg:py-32">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <div class="flex flex-col lg:flex-row gap-12 lg:gap-24">

            <!-- Kontaktní údaje -->
            <div class="w-full lg:w-2/5">
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black leading-[1.15] mb-4 md:mb-6">
                    Máte dotaz nebo<br>
                    <span class="text-bo-gray">potřebujete podporu?</span>
                </h2>
                <p class="text-sm md:text-base font-light text-bo-gray leading-relaxed mb-8 md:mb-12 max-w-md">
                    Náš tým je vám k dispozici pro jakékoliv dotazy.
                </p>

                <div class="border-l-2 border-bo-black pl-4 md:pl-6 mb-8 md:mb-10">
                    <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mb-1">Kontaktní informace</h3>
                    <p class="text-sm md:text-base font-light text-bo-gray mb-3 md:mb-4">Poptávky, nabídky a objednávky.</p>
                    <div class="flex flex-col gap-3">
                        <a href="tel:<?php echo esc_attr(preg_replace('/\s/', '', $phone)); ?>"
                           class="flex items-center gap-3 text-sm md:text-base font-light text-bo-black hover:text-bo-gray transition-colors">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                            </svg>
                            <?php echo esc_html($phone); ?>
                        </a>
                        <a href="mailto:<?php echo esc_attr($email); ?>"
                           class="flex items-center gap-3 text-sm md:text-base font-light text-bo-black hover:text-bo-gray transition-colors">
                            <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <?php echo esc_html($email); ?>
                        </a>
                    </div>
                </div>

                <!-- Distributor -->
                <div class="border-l-2 border-black/10 pl-4 md:pl-6">
                    <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mb-1">
                        <?php echo esc_html($company); ?>
                    </h3>
                </div>
            </div>

            <!-- Formulář -->
            <div class="w-full lg:w-3/5" id="poptavka">
                <?php get_template_part('template-parts/form'); ?>
            </div>

        </div>
    </div>
</section>

<!-- Mapa -->
<section class="h-[300px] md:h-[500px]">
    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1281.3899238784618!2d14.489698771288928!3d50.03422092190318!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x470b93ccb52338b9%3A0x66e688b589a061b0!2sKaplanova%202252%2F8%2C%20148%2000%20Praha%2011-Chodov!5e0!3m2!1scs!2scz!4v1777290492339!5m2!1scs!2scz"
            width="100%" height="100%" style="border:0;" allowfullscreen=""
            loading="lazy" referrerpolicy="no-referrer-when-downgrade">
    </iframe>
</section>

<?php get_footer(); ?>