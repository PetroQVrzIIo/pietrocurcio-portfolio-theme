<?php get_header(); ?>

<!-- HERO SECTION (solo homepage) -->
<section class="homepage-hero">

    <div class="container pb-5">
        <div class="row gx-4 align-items-center">

            <div class="col-md-5">
                <div class="text-center text-lg-start">
                    <div class="badge bg-gradient-primary-to-secondary text-white mb-4 badge-inline">
                        <div class="text-uppercase">Sviluppo Web · Design · Marketing</div>
                    </div>

<div id="heroSubtitle" class="fs-3 fw-light text-muted">
                        La scelta giusta per il tuo progetto
                    </div>
                    <div id="heroTitleWrapper" class="title-wrapper">
                        <div id="sporeLayer" class="spore-layer"></div>
                        <div id="heroInterference" class="interference"></div>
                        <div id="scanLine" class="scan-line"></div>
<h1 id="heroTitle" class="display-3 fw-bolder mb-5">
                            <span class="text-gradient">Sviluppatore Web & Human Agent</span>
                        </h1>
                    </div>

                    <div class="hero-buttons">
                        <a id="btnChiSono" class="btn btn-primary btn-lg px-5 py-3" href="<?php echo home_url('/chi-sono'); ?>">Scopri chi sono</a>
                        <a id="btnFocusLavorativo" class="btn btn-primary btn-lg px-5 py-3" href="<?php echo home_url('/focus-lavorativo'); ?>">Focus Lavorativo</a>
                    </div>

                </div> <!-- CHIUDE text-center -->
            </div> <!-- CHIUDE col-md-5 -->

            <div class="col-md-7">
                <div class="d-flex justify-content-center mt-5 mt-lg-0">
                    <div class="profile">
                        <img class="profile-img" src="<?php echo get_template_directory_uri(); ?>/assets/img/profile.png" alt="Profile" />
                    </div>
                </div>
            </div>

        </div> <!-- CHIUDE row -->
    </div> <!-- CHIUDE container -->
</section>

<main>
    <?php 
      if (have_posts()) :
        while (have_posts()) : the_post();
          the_content(); // Elementor inietta qui il layout della home
        endwhile;
      endif;
    ?>

    

    
                

</main>

<?php get_footer(); ?>