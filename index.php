<?php
// Basic index - will show latest posts or the front page
//get_header();
?>
<?php get_template_part('template-parts/header');?>
<div class="container mx-auto px-4 py-20">
  <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <h2 class="text-3xl font-bold"><?php the_title(); ?></h2>
      <div class="entry-content mt-6"><?php the_content(); ?></div>
    </article>
  <?php endwhile; else: ?>
    <p><?php esc_html_e('No content found', 'skweela-wp-theme'); ?></p>
  <?php endif; ?>
</div>

<?php get_template_part('template-parts/footer') ?>
