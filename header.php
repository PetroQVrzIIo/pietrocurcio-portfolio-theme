<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="<?php echo esc_attr(get_page_seo_description()); ?>">
    <meta name="author" content="Pietro Curcio">
    <title><?php wp_title('|', false, 'right'); ?></title>
    <link rel="canonical" href="<?php echo esc_url(get_permalink()); ?>">
    
    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="<?php echo get_template_directory_uri(); ?>/assets/favicon.ico">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@100;200;300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    
    <!-- Fira Code - Font Matrix Style -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fira+Code:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap CSS (Grid System) -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.8.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Bootstrap JS (per navbar toggle) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-light">

    <div class="container px-5">

        <!-- Logo -->
        <a class="navbar-brand" href="<?php echo home_url(); ?>">Pietro Curcio</a>

        <!-- Mobile toggle -->
        <button id="navbarToggler" class="navbar-toggler" type="button" data-bs-toggle="collapse"
            data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent"
            aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav ms-auto mb-2 mb-lg-0 small fw-bolder">

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo home_url(); ?>">Home</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo home_url('/chi-sono'); ?>">Chi sono</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo home_url('/competenze'); ?>">Competenze</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo home_url('/focus-lavorativo'); ?>">Focus lavorativo</a>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="<?php echo home_url('/contatti'); ?>">Contatti</a>
                </li>

            </ul>
        </div>

    </div>
</nav>
