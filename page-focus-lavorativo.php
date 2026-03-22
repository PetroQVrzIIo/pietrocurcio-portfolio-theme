<?php
/*
Template Name: Focus Lavorativo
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

    
    


<?php get_footer(); ?>
