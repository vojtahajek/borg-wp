</main>

<footer class="border-t border-white/5 pt-16 pb-8">
    <div class="max-w-[1920px] mx-auto px-16">

        <!-- Horní část: logo + odkazy -->
        <div class="flex flex-col md:flex-row justify-between gap-12 pb-16 border-b border-white/5">

            <!-- Logo + popis -->
            <div class="max-w-sm">
                <?php if (has_custom_logo()) : ?>
                    <div class="mb-4">
                        <?php the_custom_logo(); ?>
                    </div>
                <?php else : ?>
                    <p class="text-sm font-medium tracking-[0.2em] mb-4">BORG & OVERSTRÖM</p>
                <?php endif; ?>
                <p class="text-sm text-white/40 leading-relaxed">
                    <?php echo esc_html(get_theme_mod('borg_company', 'PPM-WATER SERVICE s.r.o.')); ?>
                </p>
            </div>

            <!-- Odkazy -->
            <div class="flex flex-col sm:flex-row gap-16">

                <!-- Produkty -->
                <div>
                    <p class="text-xs font-medium tracking-[0.2em] uppercase text-white/40 mb-6">Produkty</p>
                    <div class="flex flex-col gap-3">
                        <?php
                        $products = new WP_Query([
                            'post_type'      => 'bo_product',
                            'posts_per_page' => -1,
                            'orderby'        => 'menu_order',
                            'order'          => 'ASC',
                        ]);
                        if ($products->have_posts()) :
                            while ($products->have_posts()) : $products->the_post(); ?>
                                <a href="<?php the_permalink(); ?>"
                                   class="text-sm text-white/50 hover:text-white transition-colors">
                                    <?php the_title(); ?>
                                </a>
                            <?php endwhile;
                            wp_reset_postdata();
                        endif;
                        ?>
                    </div>
                </div>

                <!-- Navigace -->
                <div>
                    <p class="text-xs font-medium tracking-[0.2em] uppercase text-white/40 mb-6">Navigace</p>
                    <div class="flex flex-col gap-3">
                        <a href="<?php echo esc_url(home_url('/#benefity')); ?>"
                           class="text-sm text-white/50 hover:text-white transition-colors">Technologie</a>
                        <a href="<?php echo esc_url(home_url('/#kalkulacka')); ?>"
                           class="text-sm text-white/50 hover:text-white transition-colors">Kalkulačka úspor</a>
                    </div>
                </div>

                <!-- Kontakt -->
                <div>
                    <p class="text-xs font-medium tracking-[0.2em] uppercase text-white/40 mb-6">Kontakt</p>
                    <?php
                    $phone   = get_theme_mod('borg_phone', '+420 XXX XXX XXX');
                    $email   = get_theme_mod('borg_email', 'info@vodnifiltry.cz');
                    $address = get_theme_mod('borg_address', 'Praha');
                    ?>
                    <div class="flex flex-col gap-3">
                        <a href="tel:<?php echo esc_attr(preg_replace('/\s/', '', $phone)); ?>"
                           class="text-sm text-white/50 hover:text-white transition-colors">
                            <?php echo esc_html($phone); ?>
                        </a>
                        <a href="mailto:<?php echo esc_attr($email); ?>"
                           class="text-sm text-white/50 hover:text-white transition-colors">
                            <?php echo esc_html($email); ?>
                        </a>
                        <span class="text-sm text-white/50">
                            <?php echo esc_html($address); ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Spodní lišta -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 pt-8">
            <p class="text-xs text-white/30">
                &copy; <?php echo date('Y'); ?> PPM-WATER SERVICE s.r.o. Všechna práva vyhrazena.
            </p>
        </div>

    </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>