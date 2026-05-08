<?php
/**
 * Hlavní stránka (Hub) – struktura AIDA
 * @package BorgCZ
 */
get_header();
?>

<!-- Hero -->
<section class="relative min-h-screen flex items-end pb-16 md:items-center md:pb-0 overflow-hidden" id="uvod">
    <?php $hero_image = get_field('hero_image'); if ($hero_image) : ?>
        <img src="<?php echo esc_url($hero_image['url']); ?>"
             alt="<?php echo esc_attr($hero_image['alt']); ?>"
             class="absolute inset-0 w-full h-full object-cover"
             loading="eager">
    <?php else : ?>
        <div class="absolute inset-0 bg-bo-dark"></div>
    <?php endif; ?>

    <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-black/90 via-black/60 to-black/20"></div>

    <div class="relative z-10 max-w-[1920px] mx-auto px-6 md:px-16 w-full pt-28 md:pt-0">
        <h1 class="text-3xl md:text-5xl lg:text-7xl font-light tracking-tight max-w-xl">
            <?php echo esc_html(get_field('hero_title') ?: 'Udržitelné výdejníky pitné vody pro výjimečné interiéry'); ?>
        </h1>

        <p class="mt-4 md:mt-6 text-base md:text-lg lg:text-xl font-light text-white/60 max-w-xl leading-relaxed">
            <?php echo esc_html(get_field('hero_subtitle') ?: 'Prémiové sodobary s pokročilou filtrací a hygienickými technologiemi.'); ?>
        </p>

        <div class="mt-8 md:mt-10 flex flex-col sm:flex-row gap-4 max-w-sm sm:max-w-none">
            <a href="#produkty" class="btn-primary text-center">Prozkoumat modely</a>
            <a href="#poptavka" class="btn-secondary text-center">Získat nabídku</a>
        </div>
    </div>
</section>

<!-- Benefity -->
<section class="bg-white py-12 md:py-20 lg:py-32" id="benefity">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black mb-10 md:mb-16 max-w-2xl">
            <?php echo esc_html(get_field('benefits_heading') ?: 'Méně plastu. Více kvality.'); ?>
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-10 md:gap-8">
            <?php for ($i = 1; $i <= 3; $i++) :
                $number = get_field("benefit_{$i}_number");
                $unit   = get_field("benefit_{$i}_unit");
                $title  = get_field("benefit_{$i}_title");
                $text   = get_field("benefit_{$i}_text");
                if (!$number) continue;
            ?>
                <div>
                    <p class="text-4xl md:text-5xl lg:text-6xl font-light leading-none text-bo-black">
                        <?php echo esc_html($number); ?>
                        <span class="text-lg md:text-xl text-bo-gray"><?php echo esc_html($unit); ?></span>
                    </p>
                    <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mt-3 md:mt-4 mb-2">
                        <?php echo esc_html($title); ?>
                    </h3>
                    <p class="text-sm md:text-base font-light text-bo-gray leading-relaxed">
                        <?php echo esc_html($text); ?>
                    </p>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- Produkty – střídavý layout, max 4 modely -->
<section id="produkty">
    <?php
    $products = new WP_Query([
        'post_type'      => 'bo_product',
        'posts_per_page' => 4,
        'orderby'        => 'menu_order',
        'order'          => 'ASC',
    ]);

    if ($products->have_posts()) :
        $index = 0;
        while ($products->have_posts()) : $products->the_post();
            $model      = get_field('model_name');
            $model_logo = get_field('model_logo');
            $even       = $index % 2 === 1;
            $light      = $index % 2 === 1;
    ?>
            <div class="flex flex-col min-h-[400px] md:min-h-[760px] <?php echo $even ? 'md:flex-row-reverse' : 'md:flex-row'; ?>
                        <?php echo $light ? 'bg-bo-off' : 'bg-bo-black'; ?>">

                <div class="w-full md:w-1/2 aspect-[4/3] md:aspect-auto overflow-hidden">
                    <?php if (has_post_thumbnail()) :
                        the_post_thumbnail('product-hero', [
                            'class'   => 'w-full h-full object-cover',
                            'loading' => 'lazy',
                        ]);
                    endif; ?>
                </div>

                <div class="w-full md:w-1/2 flex <?php echo $even ? 'justify-end' : 'justify-start'; ?>">
                    <div class="w-full max-w-[960px] flex flex-col justify-center p-6 sm:p-10 md:p-16 lg:p-24">

                        <?php if ($model_logo) : ?>
                            <img src="<?php echo esc_url($model_logo['url']); ?>"
                                alt="<?php echo esc_attr($model ?: get_the_title()); ?>"
                                class="block self-start h-12 md:h-20 max-w-[200px] md:max-w-[250px] w-auto object-contain mb-6 md:mb-8
                                        <?php echo $light ? '' : 'invert'; ?>"
                                loading="lazy">
                        <?php else : ?>
                            <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight mb-6 md:mb-8
                                    <?php echo $light ? 'text-black' : 'text-white'; ?>">
                                <?php echo esc_html($model ?: get_the_title()); ?>
                            </h3>
                        <?php endif; ?>

                        <p class="text-base md:text-lg lg:text-xl font-light leading-relaxed max-w-md mb-6 md:mb-10
                                  <?php echo $light ? 'text-bo-gray' : 'text-white/60'; ?>">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <?php
                        $has_techs = get_field('tech_name_1') || get_field('tech_name_2');
                        if ($has_techs) : ?>
                            <div class="flex gap-4 md:gap-6 mb-6 md:mb-10">
                                <?php for ($t = 1; $t <= 2; $t++) :
                                    $icon = get_field("tech_icon_{$t}");
                                    $name = get_field("tech_name_{$t}");
                                    if (!$name) continue;
                                ?>
                                    <div class="flex items-center gap-2 md:gap-3">
                                        <?php if ($icon) : ?>
                                            <img src="<?php echo esc_url($icon['url']); ?>"
                                                 alt="<?php echo esc_attr($name); ?>"
                                                 class="w-8 h-8 md:w-10 md:h-10 <?php echo $light ? '' : 'invert'; ?>"
                                                 loading="lazy">
                                        <?php endif; ?>
                                        <span class="text-[11px] font-medium tracking-[0.2em] uppercase <?php echo $light ? 'text-bo-black' : 'text-white'; ?>">
                                            <?php echo esc_html($name); ?>
                                        </span>
                                    </div>
                                <?php endfor; ?>
                            </div>
                        <?php endif; ?>

                        <div class="flex flex-col sm:flex-row gap-3 md:gap-4">
                            <a href="<?php the_permalink(); ?>"
                               class="<?php echo $light ? 'btn-primary-light' : 'btn-primary'; ?>">
                                Prozkoumat model
                            </a>
                            <a href="#poptavka"
                               class="<?php echo $light ? 'btn-secondary-light' : 'btn-secondary'; ?>">
                                Získat nabídku
                            </a>
                        </div>
                    </div>
                </div>
            </div>
    <?php
            $index++;
        endwhile;
        wp_reset_postdata();
    endif;
    ?>

    <?php
    $total = wp_count_posts('bo_product')->publish;
    if ($total > 4) : ?>
        <div class="bg-bo-black py-10 md:py-16">
            <div class="max-w-[1920px] mx-auto px-6 md:px-16 text-center">
                <a href="<?php echo esc_url(get_post_type_archive_link('bo_product')); ?>"
                   class="btn-secondary">
                    Zobrazit všechny modely
                </a>
            </div>
        </div>
    <?php endif; ?>
</section>

<!-- Kalkulačka úspor -->
<section class="bg-white py-12 md:py-20 lg:py-32" id="kalkulacka">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black text-center mb-10 md:mb-16">
            Kolik plastových lahví ušetříte s Borg & Overström?
        </h2>
        <?php get_template_part('template-parts/calculator'); ?>
    </div>
</section>

<!-- Poptávkový formulář -->
<section class="bg-white py-12 md:py-20 lg:py-32" id="poptavka">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <?php get_template_part('template-parts/form'); ?>
    </div>
</section>

<?php get_footer(); ?>