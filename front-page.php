<?php
/* Template for the landing page replicating the React LandingPage */
?>
<?php get_template_part('template-parts/header');?>
<?php get_template_part('template-parts/hero'); ?>

<main>
  <?php get_template_part('template-parts/portals-section'); ?>
  <?php get_template_part('template-parts/benefits-section'); ?>
  <?php get_template_part('template-parts/advantages-section'); ?>
  <?php get_template_part('template-parts/establishment-section'); ?>
  <?php get_template_part('template-parts/why-choose-section'); ?>
  <?php get_template_part('template-parts/features-grid'); ?>
  <?php get_template_part('template-parts/final-cta'); ?>
  
</main>

<?php get_template_part('template-parts/footer') ?>
