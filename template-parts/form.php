<?php
/**
 * Poptávkový formulář
 * @package BorgCZ
 */
$model = $args['model'] ?? '';
?>
<div class="w-full max-w-[900px] mx-auto bg-white p-6 md:p-12" id="contact-form-widget">

    <h3 class="text-xl md:text-2xl lg:text-3xl font-light tracking-tight text-bo-black mb-10 md:mb-12">
        <?php echo $model
            ? 'Máte zájem o ' . esc_html($model) . '?'
            : esc_html(get_field('form_title') ?: 'Nezávazná poptávka'); ?>
    </h3>

    <?php if (shortcode_exists('contact-form-7')) : ?>

        <div class="bo-cf7-wrapper">
            <?php echo do_shortcode('[contact-form-7 id="4b4d3c1" title="Poptávkový formulář"]'); ?>
        </div>

    <?php else : ?>

        <form action="<?php echo esc_url(admin_url('admin-post.php')); ?>" method="POST" class="flex flex-col">
            <?php if ($model) : ?>
                <input type="hidden" name="product_model" value="<?php echo esc_attr($model); ?>">
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-12 gap-y-8 md:gap-y-10 mb-8">

                <div class="col-span-1">
                    <input type="text" name="name" required
                           class="w-full border-b border-black pb-3 bg-transparent text-sm md:text-base text-black placeholder-black/70 focus:outline-none focus:border-black transition-colors rounded-none"
                           placeholder="Jméno a příjmení *">
                </div>

                <div class="col-span-1">
                    <input type="tel" name="phone"
                           class="w-full border-b border-black pb-3 bg-transparent text-sm md:text-base text-black placeholder-black/70 focus:outline-none focus:border-black transition-colors rounded-none"
                           placeholder="Telefon (volitelné)">
                </div>

                <div class="col-span-1 md:col-span-2">
                    <input type="email" name="email" required
                           class="w-full border-b border-black pb-3 bg-transparent text-sm md:text-base text-black placeholder-black/70 focus:outline-none focus:border-black transition-colors rounded-none"
                           placeholder="E-mail *">
                </div>

                <div class="col-span-1 md:col-span-2">
                    <textarea name="message" rows="1"
                              class="w-full border-b border-black pb-3 bg-transparent text-sm md:text-base text-black placeholder-black/70 focus:outline-none focus:border-black transition-colors resize-none overflow-hidden rounded-none"
                              placeholder="Zpráva (volitelné)"
                              oninput="this.style.height = ''; this.style.height = this.scrollHeight + 'px'"></textarea>
                </div>
            </div>

            <div class="flex flex-col md:flex-row gap-6 md:gap-8 mt-2 items-start md:items-center justify-between">

                <p class="text-sm md:text-base font-light text-bo-gray leading-relaxed pr-0 md:pr-12 max-w-2xl">
                    <?php echo wp_kses_post(get_field('form_text') ?: 'Informace, které do tohoto formuláře zadáte, budou použity pro účely kontaktování ohledně vašeho dotazu. Podrobnosti o tom, jak chráníme a spravujeme vaše údaje, najdete v našich <a href="https://www.vodnifiltry.cz/podminky-ochrany-osobnich-udaju/"
                        class="font-medium text-bo-black hover:underline">zásadách ochrany osobních údajů</a>.'); ?>
                </p>

                <button type="submit" class="btn-primary-light shrink-0">Odeslat</button>

            </div>
        </form>

    <?php endif; ?>
</div>