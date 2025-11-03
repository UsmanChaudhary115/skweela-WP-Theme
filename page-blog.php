<?php
/* Template Name: Blog */
//get_header();
?>
<?php get_template_part('template-parts/header');?>
<!-- Hero Section -->
<section class="relative bg-gradient-to-br from-[#00a6e3] via-[#25245f] to-[#d92d8a] min-h-[60vh] flex items-center justify-center overflow-hidden">
  <!-- Glassmorphism Background Elements -->
  <div class="absolute inset-0">
    <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#d92d8a]/20 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-1000"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-[#00a6e3]/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-500"></div>
  </div>

  <!-- Floating Elements -->
  <<div class="absolute top-32 left-20 w-4 h-4 bg-white/30 rounded-full backdrop-blur-md float-y"></div>
  <div class="absolute top-40 right-32 w-6 h-6 bg-[#d92d8a]/30 rounded-full backdrop-blur-md float-y-delay-1"></div>
  <div class="absolute bottom-32 left-32 w-8 h-8 bg-[#00a6e3]/20 rounded-full backdrop-blur-md float-y-delay-2"></div>

  <div class="container mx-auto px-4 relative z-10">
    <div class="max-w-4xl mx-auto text-center text-white">
      <div class="mb-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="200">
        <img 
          src="https://images.unsplash.com/photo-1441034281545-78296c3a6934?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHxlZHVjYXRpb24lMjBibG9nJTIwd3JpdGluZyUyMHN0dWR5fGVufDF8fHx8MTc1ODAyNjM0M3ww&ixlib=rb-4.1.0&q=80&w=1080"
          alt="Blog Education"
          class="w-24 h-24 mx-auto rounded-2xl shadow-2xl"
        />
      </div>
      <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="300">
        Blog Skweela
      </h1>
      <p class="text-xl leading-relaxed text-white/90 max-w-2xl mx-auto" data-aos="fade-up" data-aos-duration="1000" data-aos-delay="400">
        Découvrez les dernières actualités, conseils et innovations dans le domaine de l'éducation moderne avec Skweela.
      </p>
    </div>
  </div>
</section>

<!-- Blog Content -->
<section class="py-20 bg-white">
  <div class="container mx-auto px-4">
    <div class="max-w-7xl mx-auto grid lg:grid-cols-2 gap-16 items-center">
      
      <!-- Content -->
      <div class="space-y-8 aos-fade-right">
        <h2 class="text-4xl font-bold text-[#010433] leading-tight">
          L'avenir de l'éducation numérique
        </h2>
        <p class="text-lg text-gray-600 leading-relaxed">
          Découvrez comment les plateformes éducatives modernes transforment l'apprentissage et la gestion scolaire. De la collaboration en temps réel aux outils d'analyse avancés, explorez les innovations qui façonnent l'éducation de demain.
        </p>

        <div class="space-y-4">
          <div class="flex items-start gap-3">
            <div class="w-2 h-2 bg-[#00a6e3] rounded-full mt-3"></div>
            <p class="text-gray-700">Collaboration en temps réel entre enseignants, élèves et parents</p>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-2 h-2 bg-[#d92d8a] rounded-full mt-3"></div>
            <p class="text-gray-700">Analyses et tableaux de bord pour un suivi personnalisé</p>
          </div>
          <div class="flex items-start gap-3">
            <div class="w-2 h-2 bg-[#25245f] rounded-full mt-3"></div>
            <p class="text-gray-700">Intégration fluide de tous les outils éducatifs</p>
          </div>
        </div>

        <a href="#" class="inline-flex items-center gap-2 bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl">
          En savoir plus
          <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
          </svg>
        </a>
      </div>

      <!-- Image -->
      <div class="relative aos-fade-left">
        <div class="relative group bg-white rounded-3xl p-8 shadow-2xl border border-gray-100 transition-transform duration-300 hover:scale-105">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/e1920be74778a920e78af266aeb53195b481021d.png" alt="Digital Education Collaboration" class="w-full h-auto rounded-2xl"/>
        </div>
        <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/10 rounded-full backdrop-blur-sm float-y"></div>
        <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/10 rounded-full backdrop-blur-sm float-y-delay-1"></div>
      </div>

    </div>
  </div>
</section>

<!-- Related Articles -->
<section class="py-20 bg-gradient-to-br from-[#f8fafc] to-[#e2e8f0]">
  <div class="container mx-auto px-4">
    <div class="text-center mb-16" data-aos="fade-up">
      <h2 class="text-4xl font-bold text-[#010433] mb-6">Articles Récents</h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Explorez nos derniers articles sur l'innovation éducative et les meilleures pratiques de gestion scolaire.
      </p>
    </div>

    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-8 max-w-7xl mx-auto">
      <?php
        $args = array(
          'post_type' => 'post',
          'posts_per_page' => 6,
          'orderby' => 'date',
          'order' => 'DESC'
        );

        $query = new WP_Query($args);

        if ($query->have_posts()) :
          while ($query->have_posts()) : $query->the_post(); ?>
            <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-6 shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-[1.02] border border-white/50" data-aos="fade-up" data-aos-delay="100">
              <div class="mb-4">
                <?php
                $categories = get_the_category();
                if (!empty($categories)) {
                  echo '<span class="inline-block bg-[#d92d8a]/10 text-[#d92d8a] px-3 py-1 rounded-full text-xs font-medium tracking-wide uppercase">'
                    . esc_html($categories[0]->name) . '</span>';
                }
                ?>
              </div>

              <?php if (has_post_thumbnail()) : ?>
                <a href="<?php the_permalink(); ?>">
                  <img src="<?php the_post_thumbnail_url('medium_large'); ?>" alt="<?php the_title(); ?>" class="rounded-lg mb-4 w-full h-48 object-cover">
                </a>
              <?php endif; ?>

              <h3 class="text-xl font-bold text-[#010433] mb-3 leading-tight">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
              </h3>

              <p class="text-gray-600 mb-4 leading-relaxed">
                <?php echo wp_trim_words(get_the_excerpt(), 25, '...'); ?>
              </p>

              <div class="flex items-center justify-between">
                <span class="text-sm text-gray-500"><?php echo get_the_date(); ?></span>
                <a href="<?php the_permalink(); ?>" class="text-[#00a6e3] hover:text-[#0088c7] p-0 h-auto font-medium">Lire plus →</a>
              </div>
            </div>
          <?php endwhile; ?>
          <div class="mt-10 flex justify-center">
            <?php
              echo paginate_links(array(
                'total' => $query->max_num_pages,
              ));
            ?>
          </div>
          <?php
          wp_reset_postdata();
        else :
          echo '<p class="text-center text-gray-500">Aucun article trouvé pour le moment.</p>';
        endif;
      ?>
    </div>
  </div>
</section>

<!-- Newsletter moved into footer -->

<!-- Footer -->
<?php get_template_part('template-parts/footer') ?>
