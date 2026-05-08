<?php
/**
 * Archiv všech produktů
 * @package BorgCZ
 */
get_header();

$type_labels = [
    'chilled'   => 'Chlazená',
    'ambient'   => 'Pokojová',
    'sparkling' => 'Perlivá',
    'hot'       => 'Horká',
];
?>

<!-- Hero -->
<section class="bg-bo-off pt-32 pb-12 md:pb-20">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray mb-4">Kolekce</p>
        <h1 class="text-3xl md:text-5xl lg:text-7xl font-light tracking-tight text-bo-black max-w-2xl leading-[1.15]">
            Všechny modely
        </h1>
        <p class="mt-4 text-sm md:text-base font-light text-bo-gray leading-relaxed">
            Prozkoumejte kompletní nabídku výdejníků a kohoutových systémů Borg & Overström.
        </p>
    </div>
</section>

<!-- Produktový grid -->
<section class="bg-bo-off pb-12 md:pb-20 lg:pb-32">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if (have_posts()) :
                while (have_posts()) : the_post();
                    $model       = get_field('model_name');
                    $model_logo  = get_field('model_logo');
                    $water_types = get_field('water_types');
            ?>
                <a href="<?php the_permalink(); ?>" class="group bg-white border border-black/5
                          hover:border-black/15 transition-all overflow-hidden flex flex-col">

                    <div class="aspect-[4/3] overflow-hidden bg-black/5">
                        <?php if (has_post_thumbnail()) :
                            the_post_thumbnail('product-card', [
                                'class'   => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700',
                                'loading' => 'lazy',
                            ]);
                        endif; ?>
                    </div>

                    <div class="p-6 md:p-8 flex flex-col flex-grow">

                        <?php if ($model_logo) : ?>
                            <img src="<?php echo esc_url($model_logo['url']); ?>"
                                 alt="<?php echo esc_attr($model); ?>"
                                 class="h-8 w-auto object-contain object-left mb-3">
                        <?php else : ?>
                            <h2 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mb-3">
                                <?php echo esc_html($model ?: get_the_title()); ?>
                            </h2>
                        <?php endif; ?>

                        <p class="text-sm md:text-base font-light text-bo-gray leading-relaxed mb-6 flex-grow">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <?php if ($water_types) : ?>
                            <div class="flex flex-wrap gap-2 mb-6">
                                <?php foreach ($water_types as $type) : ?>
                                    <span class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray
                                                 border border-black/10 px-3 py-1">
                                        <?php echo esc_html($type_labels[$type] ?? $type); ?>
                                    </span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>

                        <span class="inline-flex items-center gap-2 text-sm md:text-base font-light text-bo-black
                                     group-hover:gap-3 transition-all">
                            Zjistit více
                            <span class="group-hover:translate-x-1 transition-transform">→</span>
                        </span>
                    </div>
                </a>
            <?php
                endwhile;
            endif;
            ?>
        </div>

    </div>
</section>

<!-- CTA -->
<section class="bg-bo-black py-12 md:py-20 lg:py-32">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16 text-center">
        <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight mb-4 md:mb-6">Potřebujete pomoct s výběrem?</h2>
        <p class="text-sm md:text-base font-light text-white/50 leading-relaxed mb-6 md:mb-10">Rádi vám poradíme s výběrem modelu pro vaše prostředí.</p>
        <a href="<?php echo esc_url(home_url('/#poptavka')); ?>" class="btn-primary">
            Nezávazná poptávka
        </a>
    </div>
</section>

<?php get_footer(); ?>