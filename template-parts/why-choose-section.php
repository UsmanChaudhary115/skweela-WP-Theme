<?php
/**
 * Template Part: Why Choose Section
 */
?>

<section class="py-20 relative overflow-hidden">
  <div class="absolute inset-0 bg-gradient-to-br from-[#00a6e3] via-[#094f85] to-[#25245f]"></div>
  <div class="absolute inset-0 opacity-10" style="background-image: url('data:image/svg+xml,%3Csvg width=\'100\' height=\'100\' viewBox=\'0 0 100 100\' xmlns=\'http://www.w3.org/2000/svg\'%3E%3Cg fill=\'white\' fill-opacity=\'0.1\'%3E%3Cpolygon points=\'50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40\'/%3E%3C/g%3E%3C/svg%3E');"></div>
  <div class="container mx-auto px-4 relative">
    <div 
      class="text-center mb-16"
      data-aos="fade-up" 
      data-aos-duration="800"
    >
      <h2 class="text-4xl font-bold text-white mb-6">
        Pourquoi choisir Skweela ?
      </h2>
      <p class="text-lg text-white/90 max-w-4xl mx-auto leading-relaxed">
        La force de notre logiciel réside dans sa simplicité et son accessibilité. 
        Entrez dans cette plateforme et découvrez-en les avantages. 
        Les tâches administratives au sein d'une école sont une préoccupation 
        prépondérante, surtout lorsqu'elles sont traitées manuellement.
      </p>
    </div>

    <div class="grid lg:grid-cols-3 gap-12 items-center">
      
      <!-- Left Features -->
      <div class="space-y-6">
        <?php 
          $left_features = [
            "Facile d'utilisation de l'application mobile",
            "Enregistrement rapide des présences",
            "Automatisation des bibliothèques",
            "Une gestion efficace des frais"
          ];
          foreach ($left_features as $index => $title): 
        ?>
          <div 
            class="flex items-center gap-4 group"
            data-aos="fade-right"
            data-aos-delay="<?php echo $index * 100; ?>"
            data-aos-duration="600"
          >
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-[#d92d8a] rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10 2C5.58 2 2 5.58 2 10s3.58 8 8 8
                           8-3.58 8-8-3.58-8-8-8zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-lg font-semibold text-[#100031] group-hover:text-[#00a6e3] transition-colors duration-300">
              <?php echo $title; ?>
            </h3>
          </div>
        <?php endforeach; ?>
      </div>

      <!-- Center Image -->
      <div 
        class="relative"
        data-aos="zoom-in"
        data-aos-duration="800"
      >
        <div class="relative mx-auto">
          <div class="w-full h-[400px] bg-gradient-to-br from-[#00a6e3]/10 to-[#d92d8a]/10 rounded-3xl flex items-center justify-center relative overflow-hidden">
            
            <div class="relative">
              <img 
                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/440db7e4cef6613decf0a22b4f89c42b97be12e8.png'); ?>" 
                alt="SKWEELA Mobile App" 
                class="w-64 h-auto rounded-2xl shadow-2xl" />
            </div>

            <div class="absolute top-10 left-10 w-16 h-16 bg-[#d92d8a]/20 rounded-full animate-bounce-slow"></div>
            <div class="absolute bottom-10 right-10 w-12 h-12 bg-[#00a6e3]/20 rounded-full animate-bounce-slower"></div>
          </div>
        </div>
      </div>

      <!-- Right Features -->
      <div class="space-y-6">
        <?php 
          $right_features = [
            "Gestion des admissions",
            "Gestion de l'inventaire",
            "Gestion des transports",
            "Gestion facile des horaires"
          ];
          foreach ($right_features as $index => $title): 
        ?>
          <div 
            class="flex items-center gap-4 group flex-row-reverse text-right"
            data-aos="fade-left"
            data-aos-delay="<?php echo $index * 100; ?>"
            data-aos-duration="600"
          >
            <div class="flex-shrink-0">
              <div class="w-12 h-12 bg-[#d92d8a] rounded-full flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20">
                  <path d="M10 2C5.58 2 2 5.58 2 10s3.58 8 8 8
                           8-3.58 8-8-3.58-8-8-8zm1 11H9v-2h2v2zm0-4H9V5h2v4z"/>
                </svg>
              </div>
            </div>
            <h3 class="text-lg font-semibold text-[#100031] group-hover:text-[#00a6e3] transition-colors duration-300">
              <?php echo $title; ?>
            </h3>
          </div>
        <?php endforeach; ?>
      </div>

    </div>
  </div>
</section>
