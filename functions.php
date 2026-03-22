<?php
// Registra il menu principale
function register_my_menus() {
    register_nav_menu('main-menu', __('Menu Principale'));
}
add_action('after_setup_theme', 'register_my_menus');


// Enqueue degli asset (CSS e JS)
function pietrocurcio_enqueue_assets() {
    $theme_uri = get_template_directory_uri();

    // CSS principale del tema
    wp_enqueue_style(
        'pietrocurcio-main-css',
        $theme_uri . '/css/main.css',
        array(),
        null
    );

    // CSS per la Home Page (front-page)
    if (is_front_page()) {
        wp_enqueue_style(
            'pietrocurcio-front-page-css',
            $theme_uri . '/css/front-page.css',
            array('pietrocurcio-main-css'),
            null
        );
    }

    // CSS Stile Code per pagina Chi Sono
    wp_enqueue_style(
        'pietrocurcio-chi-sono-css',
        $theme_uri . '/css/chi-sono.css',
        array(),
        null
    );

    // jQuery nativo di WordPress
    wp_enqueue_script('jquery');

    // Script personalizzato (caricato nel footer)
    wp_enqueue_script(
        'pietrocurcio-main-js',
        $theme_uri . '/js/scripts.js',
        array('jquery'), // dipendenza da jQuery
        null,
        true
    );

    // Variabili passate al JS
    wp_localize_script(
        'pietrocurcio-main-js',
        'themeVars',
        array(
            'themeUrl' => $theme_uri
        )
    );
}
add_action('wp_enqueue_scripts', 'pietrocurcio_enqueue_assets');


/* ============================================
   FOCUS LAVORATIVO
   Aggiungi classe body per stili CSS specifici
   ============================================ */
function add_focus_lavorativo_body_class($classes) {
    // Verifica tramite template o slug della pagina
    if (is_page_template('page-focus-lavorativo.php') || 
        get_page_template_slug() === 'page-focus-lavorativo.php' ||
        is_page('focus-lavorativo')) {
        $classes[] = 'page-focus-lavorativo';
    }
    return $classes;
}
add_filter('body_class', 'add_focus_lavorativo_body_class');


/* ============================================
   SEO - Meta Description dinamica
   ============================================ */
function get_page_seo_description() {
    $descriptions = [
        'home'             => 'Portfolio di Pietro Curcio – Sviluppatore Web specializzato in WordPress, PHP, JavaScript e soluzioni digitali su misura.',
        'chi-sono'         => 'Scopri chi è Pietro Curcio: background, esperienza e passione per lo sviluppo web.',
        'competenze'       => 'Competenze tecniche di Pietro Curcio: WordPress, PHP, JavaScript, HTML/CSS e molto altro.',
        'focus-lavorativo' => 'Il focus lavorativo di Pietro Curcio: aree di specializzazione e tipologie di progetti.',
        'contatti'         => 'Contatta Pietro Curcio per collaborazioni, progetti freelance o opportunità lavorative.',
    ];

    if (is_front_page() || is_home()) {
        return $descriptions['home'];
    }

    if (is_page()) {
        $slug = get_post_field('post_name', get_the_ID());
        return $descriptions[$slug] ?? 'Portfolio di Pietro Curcio – Sviluppatore Web.';
    }

    return 'Portfolio di Pietro Curcio – Sviluppatore Web.';
}


/* ============================================
   SEO - Open Graph & Canonical Tags
   ============================================ */
function output_seo_meta_tags() {
    $site_name = get_bloginfo('name');
    $title = is_front_page() ? $site_name : get_the_title() . ' | ' . $site_name;
    $description = get_page_seo_description();
    $url = get_permalink();
    $image = get_template_directory_uri() . '/assets/img/profile.png';

    echo '<meta property="og:type" content="website">' . "\n";
    echo '<meta property="og:title" content="' . esc_attr($title) . '">' . "\n";
    echo '<meta property="og:description" content="' . esc_attr($description) . '">' . "\n";
    echo '<meta property="og:url" content="' . esc_url($url) . '">' . "\n";
    echo '<meta property="og:image" content="' . esc_url($image) . '">' . "\n";
    echo '<meta property="og:site_name" content="' . esc_attr($site_name) . '">' . "\n";
}
add_action('wp_head', 'output_seo_meta_tags');
?>
