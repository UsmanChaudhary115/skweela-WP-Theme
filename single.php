<?php
/* single.php */
get_header();

if ( have_posts() ) :
  while ( have_posts() ) : the_post(); ?>

    <section class="py-20 bg-white">
      <div class="container mx-auto px-4">
        <?php if ( has_post_thumbnail() ) : ?>
          <!-- Two-column layout when image exists -->
          <div class="grid md:grid-cols-2 gap-12 items-center max-w-6xl mx-auto">
            <div class="w-full">
              <?php
                the_post_thumbnail( 'large', [
                  'class' => 'rounded-2xl w-full h-auto shadow-xl',
                  'alt'   => esc_attr( get_the_title() )
                ] );
              ?>
            </div>
            <div>
              <h1 class="text-4xl font-bold text-[#010433] mb-6"><?php the_title(); ?></h1>
              <div class="text-gray-700 leading-relaxed prose max-w-none">
                <?php the_content(); ?>
              </div>
            </div>
          </div>
        <?php else : ?>
          <!-- Centered content layout when no image -->
          <div class="max-w-3xl mx-auto text-center">
            <h1 class="text-4xl font-bold text-[#010433] mb-6"><?php the_title(); ?></h1>
            <div class="text-gray-700 leading-relaxed prose max-w-none">
              <?php the_content(); ?>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </section>

  <?php endwhile;
endif;

// Newsletter now included in footer

// Footer
get_template_part('template-parts/footer');
