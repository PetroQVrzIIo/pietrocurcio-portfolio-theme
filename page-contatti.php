<?php
/*
Template Name: Contatti
*/
get_header();
?>


    <!-- Punto di ingresso per Elementor -->
    <?php 
      if (have_posts()) :
        while (have_posts()) : the_post();
          the_content(); // Elementor inietta qui il contenuto della pagina
        endwhile;
      endif;
    ?>

    
     <!-- CONTACT & CV -->
                <section id="contact" class="contact-section py-5 bg-light">
                    <h2 class="text-secondary fw-bolder mb-4 text-center">Contact & Download CV</h2>

                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <?php echo do_shortcode('[contact-form-7 id="8aa1347" title="Contact form"]'); ?>
                        </div>
                    </div>
                </section>

                <div class="text-center mt-4">
                    <a href="<?php echo get_template_directory_uri(); ?>/assets/docs/Pietro Curcio CV– 2026.pdf" class="btn btn-success btn-download" target="_blank">
                        <i class="bi bi-download me-2"></i>
                        Scarica il mio CV
                    </a>
                    <p class="mt-2 text-muted">Download Curriculum Vitae</p>
                </div>

            



<?php get_footer(); ?>
