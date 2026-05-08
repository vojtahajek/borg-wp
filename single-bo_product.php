<?php
/**
 * Produktová podstránka
 * @package BorgCZ
 */
get_header();

$model       = get_field('model_name');
$model_logo  = get_field('model_logo');
$subtitle    = get_field('subtitle');
$water_types = get_field('water_types');
$hero_image  = get_field('hero_image');
$datasheet   = get_field('datasheet');
$specs_image = get_field('specs_image');
$tech_image  = get_field('tech_image');

$spec_rows = [
    'Výkon chlazení' => get_field('spec_cooling'),
    'Rozměry'        => get_field('spec_dimensions'),
    'Hmotnost'       => get_field('spec_weight'),
    'Příkon'         => get_field('spec_power'),
    'Chladivo'       => get_field('spec_refrigerant'),
    'Připojení vody' => get_field('spec_connection'),
];
$spec_rows = array_filter($spec_rows);

$techs = [];

$t1_title = get_field('tech_name_1');
if ($t1_title) {
    $techs[] = [
        'icon'  => get_field('tech_icon_1'),
        'title' => $t1_title,
        'desc'  => get_field('tech_1_desc'),
    ];
}

$t2_title = get_field('tech_name_2');
if ($t2_title) {
    $techs[] = [
        'icon'  => get_field('technologie_ikona_2'),
        'title' => $t2_title,
        'desc'  => get_field('tech_2_desc'),
    ];
}

$t3_title = get_field('tech_3_title');
if ($t3_title) {
    $techs[] = [
        'icon'  => get_field('tech_3_icon'),
        'title' => $t3_title,
        'desc'  => get_field('tech_3_desc'),
    ];
}

$gallery = [];
for ($g = 1; $g <= 4; $g++) {
    $img = get_field("gallery_{$g}");
    if ($img) $gallery[] = $img;
}

$colors = [];
for ($c = 1; $c <= 3; $c++) {
    $hex = get_field("color_{$c}");
    if ($hex) $colors[] = $hex;
}

$type_labels = [
    'chilled'   => 'Chlazená',
    'ambient'   => 'Pokojová',
    'sparkling' => 'Perlivá',
    'hot'       => 'Horká',
];
?>

<!-- Hero -->
<section class="relative min-h-screen flex items-end pb-16 md:items-center md:pb-0 overflow-hidden">
    <?php if ($hero_image) : ?>
        <img src="<?php echo esc_url($hero_image['url']); ?>"
             alt="<?php echo esc_attr($hero_image['alt']); ?>"
             class="absolute inset-0 w-full h-full object-cover"
             loading="eager">
    <?php else : ?>
        <div class="absolute inset-0 bg-bo-dark"></div>
    <?php endif; ?>

    <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-black/90 via-black/60 to-black/20"></div>

    <div class="relative z-10 max-w-[1920px] mx-auto px-6 md:px-16 w-full pt-28 md:pt-0">
        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-white/50 mb-3 md:mb-4">
            Model <?php echo esc_html($model); ?>
        </p>

        <?php if ($model_logo) : ?>
            <img src="<?php echo esc_url($model_logo['url']); ?>"
                 alt="<?php echo esc_attr($model); ?>"
                 class="h-10 sm:h-14 md:h-24 w-auto object-contain mb-4 md:mb-6 invert"
                 loading="eager">
        <?php else : ?>
            <h1 class="text-3xl md:text-5xl lg:text-7xl font-light tracking-tight mb-4 md:mb-6">
                <?php echo esc_html($model ?: get_the_title()); ?>
            </h1>
        <?php endif; ?>

        <?php if ($subtitle) : ?>
            <p class="text-sm md:text-base lg:text-xl font-light text-white/60 max-w-xl leading-relaxed">
                <?php echo esc_html($subtitle); ?>
            </p>
        <?php endif; ?>

        <div class="mt-6 md:mt-10 flex flex-col sm:flex-row gap-3 md:gap-4 max-w-sm sm:max-w-none">
            <a href="#poptavka" class="btn-primary text-center">Chci nabídku</a>
            <?php if ($datasheet) : ?>
                <a href="<?php echo esc_url($datasheet['url']); ?>" target="_blank" class="btn-secondary text-center">
                    Technický list
                </a>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Detail produktu -->
<section class="bg-white">
    <div class="flex flex-col lg:flex-row">
        <div class="w-full lg:w-1/2 aspect-[4/3] lg:aspect-auto lg:min-h-[700px]">
            <?php if (has_post_thumbnail()) :
                the_post_thumbnail('product-hero', [
                    'class' => 'w-full h-full object-cover',
                ]);
            endif; ?>
        </div>

        <div class="w-full lg:w-1/2 flex flex-col justify-center p-6 sm:p-10 md:p-16 lg:p-24">
            <?php if ($model_logo) : ?>
                <img src="<?php echo esc_url($model_logo['url']); ?>"
                     alt="<?php echo esc_attr($model); ?>"
                     class="h-14 md:h-20 lg:h-28 max-w-[200px] md:max-w-[300px] w-auto object-contain object-left mb-6 md:mb-8">
            <?php else : ?>
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black mb-6 md:mb-8">
                    <?php echo esc_html($model ?: get_the_title()); ?>
                </h2>
            <?php endif; ?>

            <div class="text-sm md:text-base font-light text-bo-gray leading-relaxed mb-8 md:mb-12 max-w-lg">
                <?php the_content(); ?>
            </div>

            <?php if ($water_types) : ?>
                <div class="border-t border-black/10 pt-6 md:pt-8 flex flex-wrap gap-4 md:gap-8">
                    <?php foreach ($water_types as $type) : ?>
                        <div class="flex items-center gap-3 md:gap-4 px-3 md:px-5 py-2 md:py-3">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/img/icons/<?php echo esc_attr($type); ?>.png"
                                 alt="<?php echo esc_attr($type_labels[$type] ?? $type); ?>"
                                 class="w-8 h-8 md:w-10 md:h-10 object-contain" loading="lazy">
                            <span class="text-sm md:text-base font-light text-bo-black">
                                <?php echo esc_html($type_labels[$type] ?? $type); ?>
                            </span>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<!-- Galerie -->
<?php if (count($gallery) >= 4) : ?>
<section class="bg-black/5 py-12 md:py-20 lg:py-32">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <?php $gallery_title = get_field('gallery_title'); if ($gallery_title) : ?>
            <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-center text-bo-black mb-10 md:mb-16 max-w-4xl mx-auto leading-tight">
                <?php echo esc_html($gallery_title); ?>
            </h2>
        <?php endif; ?>

        <div class="grid grid-cols-2 lg:grid-cols-3 gap-2 md:gap-4 lg:h-[800px]">
            <div class="col-span-2 lg:col-span-1 lg:row-span-2 overflow-hidden aspect-[4/3] lg:aspect-auto">
                <img src="<?php echo esc_url($gallery[0]['url']); ?>" alt="<?php echo esc_attr($gallery[0]['alt']); ?>" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="col-span-2 lg:col-span-2 overflow-hidden aspect-[16/9] lg:aspect-auto">
                <img src="<?php echo esc_url($gallery[1]['url']); ?>" alt="<?php echo esc_attr($gallery[1]['alt']); ?>" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="col-span-1 overflow-hidden aspect-square lg:aspect-auto">
                <img src="<?php echo esc_url($gallery[2]['url']); ?>" alt="<?php echo esc_attr($gallery[2]['alt']); ?>" class="w-full h-full object-cover" loading="lazy">
            </div>
            <div class="col-span-1 overflow-hidden aspect-square lg:aspect-auto">
                <img src="<?php echo esc_url($gallery[3]['url']); ?>" alt="<?php echo esc_attr($gallery[3]['alt']); ?>" class="w-full h-full object-cover" loading="lazy">
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Technické specifikace -->
<?php if ($spec_rows) : ?>
<section class="bg-white py-12 md:py-20 lg:py-32" id="specifikace">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black text-center mb-10 md:mb-16">
            Technické specifikace
        </h2>

        <div class="flex flex-col lg:flex-row gap-8 md:gap-16 items-start">
            <div class="w-full lg:w-1/2">
                <div class="aspect-square bg-black/5">
                    <?php if ($specs_image) : ?>
                        <img src="<?php echo esc_url($specs_image['url']); ?>" alt="Specifikace" class="w-full h-full object-cover" loading="lazy">
                    <?php endif; ?>
                </div>
            </div>

            <div class="w-full lg:w-1/2 pt-0 lg:pt-4">
                <table class="w-full text-sm md:text-base text-left border-collapse">
                    <tbody>
                        <?php foreach ($spec_rows as $label => $value) : ?>
                            <tr class="border-b border-black/10">
                                <td class="py-3 md:py-5 text-bo-gray w-1/2 font-light"><?php echo esc_html($label); ?></td>
                                <td class="py-3 md:py-5 font-medium text-right text-bo-black"><?php echo esc_html($value); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>

                <?php if ($datasheet) : ?>
                    <a href="<?php echo esc_url($datasheet['url']); ?>" target="_blank" rel="noopener"
                       class="flex items-center gap-3 md:gap-4 mt-6 md:mt-8 p-3 md:p-4 border border-black/10 hover:border-black/30 transition-colors group">
                        <div class="flex-shrink-0 w-8 h-8 md:w-10 md:h-10 flex items-center justify-center">
                            <svg class="w-6 h-6 md:w-8 md:h-8 text-bo-gray" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                            </svg>
                        </div>
                        <div class="flex-grow">
                            <p class="text-sm md:text-base font-medium text-bo-black">
                                <?php echo esc_html($model ?: get_the_title()); ?> Brožura
                            </p>
                            <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray">
                                PDF • <?php echo esc_html(size_format(filesize(get_attached_file($datasheet['ID'])))); ?>
                            </p>
                        </div>
                        <div class="flex-shrink-0 w-8 h-8 md:w-10 md:h-10 rounded-full border border-black/10 flex items-center justify-center
                                    group-hover:border-black/30 transition-colors">
                            <svg class="w-4 h-4 md:w-5 md:h-5 text-bo-black" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m0 0l6.75-6.75M12 19.5l-6.75-6.75"/>
                            </svg>
                        </div>
                    </a>
                <?php endif; ?>

                <?php if ($colors) : ?>
                    <div class="mt-8 md:mt-12">
                        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray mb-4">
                            Barevné provedení
                        </p>
                        <div class="flex gap-3 md:gap-4">
                            <?php foreach ($colors as $hex) : ?>
                                <div class="w-8 h-8 md:w-10 md:h-10 border border-black/10"
                                     style="background-color: <?php echo esc_attr($hex); ?>;"></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Technologie -->
<?php if ($techs) : ?>
<section class="bg-bo-black" id="technologie">
    <div class="flex flex-col lg:flex-row">
        <div class="w-full lg:w-1/2 flex lg:justify-end">
            <div class="w-full max-w-[960px] p-6 sm:p-10 md:p-16 lg:p-24 flex flex-col justify-center">
                <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-white mb-10 md:mb-16">
                    <?php echo esc_html(get_field('tech_heading') ?: 'Klíčové technologie'); ?>
                </h2>

                <div class="flex flex-col gap-10 md:gap-16">
                    <?php foreach ($techs as $tech) : ?>
                        <div>
                            <div class="flex items-center gap-4 md:gap-5 mb-3 md:mb-4">
                                <?php if ($tech['icon']) : ?>
                                    <img src="<?php echo esc_url($tech['icon']['url']); ?>"
                                         alt="" class="w-8 h-8 md:w-10 md:h-10 object-contain invert" loading="lazy">
                                <?php endif; ?>
                                <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-white">
                                    <?php echo esc_html($tech['title']); ?>
                                </h3>
                            </div>
                            <?php if ($tech['desc']) : ?>
                                <p class="text-sm md:text-base font-light text-white/50 leading-relaxed max-w-2xl">
                                    <?php echo esc_html($tech['desc']); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>

        <div class="w-full lg:w-1/2 aspect-[4/3] lg:aspect-auto lg:min-h-[700px]">
            <?php if ($tech_image) : ?>
                <img src="<?php echo esc_url($tech_image['url']); ?>"
                     alt="Technologie" class="w-full h-full object-cover" loading="lazy">
            <?php endif; ?>
        </div>
    </div>
</section>
<?php endif; ?>

<!-- Kalkulačka úspor -->
<section class="bg-white py-12 md:py-20 lg:py-32" id="kalkulacka">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <h2 class="text-2xl md:text-3xl lg:text-5xl font-light tracking-tight text-bo-black text-center mb-10 md:mb-16">
            Kolik plastových lahví ušetříte s Borg & Overström?
        </h2>
        <?php get_template_part('template-parts/calculator'); ?>
    </div>
</section>

<!-- Další modely -->
<section class="bg-black/5 py-12 md:py-20 lg:py-32">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <p class="text-[11px] font-medium tracking-[0.2em] uppercase text-bo-gray text-center mb-10 md:mb-16">
            Další modely
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8 max-w-5xl mx-auto">
            <?php
            $related = new WP_Query([
                'post_type'      => 'bo_product',
                'posts_per_page' => 2,
                'post__not_in'   => [get_the_ID()],
                'orderby'        => 'menu_order',
                'order'          => 'ASC',
            ]);

            if ($related->have_posts()) :
                while ($related->have_posts()) : $related->the_post();
                    $rel_logo = get_field('model_logo');
            ?>
                <a href="<?php the_permalink(); ?>"
                   class="bg-white group overflow-hidden flex flex-col transition-colors">
                    <div class="w-full aspect-[16/10] overflow-hidden">
                        <?php if (has_post_thumbnail()) :
                            the_post_thumbnail('product-card', [
                                'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-700',
                            ]);
                        endif; ?>
                    </div>

                    <div class="p-6 md:p-8 lg:p-10">
                        <?php if ($rel_logo) : ?>
                            <img src="<?php echo esc_url($rel_logo['url']); ?>"
                                 alt="<?php the_title(); ?>"
                                 class="h-8 md:h-10 w-auto object-contain object-left mb-3 md:mb-4">
                        <?php else : ?>
                            <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mb-3 md:mb-4">
                                <?php the_title(); ?>
                            </h3>
                        <?php endif; ?>

                        <p class="text-sm md:text-base font-light text-bo-gray leading-relaxed mb-6 md:mb-8">
                            <?php echo esc_html(get_the_excerpt()); ?>
                        </p>

                        <span class="btn-secondary-light">Zjistit více</span>
                    </div>
                </a>
            <?php
                endwhile;
                wp_reset_postdata();
            endif;
            ?>
        </div>
    </div>
</section>

<!-- Poptávkový formulář -->
<section class="bg-white py-12 md:py-20 lg:py-32" id="poptavka">
    <div class="max-w-[1920px] mx-auto px-6 md:px-16">
        <?php get_template_part('template-parts/form', null, ['model' => $model ?: get_the_title()]); ?>
    </div>
</section>

<?php get_footer(); ?>