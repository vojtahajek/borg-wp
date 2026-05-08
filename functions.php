<?php
/**
 * Borg & Overström CZ – functions.php
 * @package BorgCZ
 */
defined('ABSPATH') || exit;

define('BORG_VERSION', '1.0.0');
define('BORG_URI', get_template_directory_uri());


/* Theme setup */
function borg_setup(): void {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('custom-logo');
    add_theme_support('html5', ['search-form', 'gallery', 'caption', 'style', 'script']);

    add_image_size('product-hero', 1920, 1080, true);
    add_image_size('product-card', 800, 600, true);
}
add_action('after_setup_theme', 'borg_setup');


/* Enqueue: Google Fonts, Tailwind CSS, JS */
function borg_enqueue(): void {
    wp_enqueue_style('borg-fonts',
        'https://fonts.googleapis.com/css2?family=Jost:wght@300;400;500&display=swap',
        [], null);

    wp_enqueue_style('borg-style',
        BORG_URI . '/assets/css/style.css',
        ['borg-fonts'], BORG_VERSION);

    wp_enqueue_script('borg-main',
        BORG_URI . '/assets/js/main.js',
        [], BORG_VERSION, true);
}
add_action('wp_enqueue_scripts', 'borg_enqueue');


/* Custom Post Type: Produkty B&O */
function borg_register_products(): void {
    register_post_type('bo_product', [
        'labels' => [
            'name'          => 'Produkty B&O',
            'singular_name' => 'Produkt',
            'add_new_item'  => 'Přidat produkt',
            'edit_item'     => 'Upravit produkt',
        ],
        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => 'produkty',
        'rewrite'      => ['slug' => 'produkt'],
        'menu_icon'    => 'dashicons-products',
        'supports'     => ['title', 'editor', 'thumbnail', 'excerpt', 'page-attributes'],
    ]);
}
add_action('init', 'borg_register_products');


/* Customizer: Kontaktní údaje */
function borg_customize_register($wp_customize): void {
    $wp_customize->add_section('borg_contact', [
        'title'    => 'Kontaktní údaje',
        'priority' => 30,
    ]);

    $fields = [
        'borg_company' => ['label' => 'Název firmy',  'default' => 'PPM-WATER SERVICE s.r.o.'],
        'borg_phone'   => ['label' => 'Telefon',      'default' => '+420 XXX XXX XXX'],
        'borg_email'   => ['label' => 'E-mail',       'default' => 'info@vodnifiltry.cz'],
        'borg_address' => ['label' => 'Adresa',       'default' => 'Praha'],
        'borg_ico'     => ['label' => 'IČO',          'default' => ''],
    ];

    foreach ($fields as $id => $field) {
        $wp_customize->add_setting($id, [
            'default'           => $field['default'],
            'sanitize_callback' => 'sanitize_text_field',
        ]);
        $wp_customize->add_control($id, [
            'label'   => $field['label'],
            'section' => 'borg_contact',
            'type'    => 'text',
        ]);
    }
}
add_action('customize_register', 'borg_customize_register');


/* Odstranění nepotřebných WP výstupů */
remove_action('wp_head', 'print_emoji_detection_script', 7);
remove_action('wp_print_styles', 'print_emoji_styles');
remove_action('wp_head', 'wp_generator');