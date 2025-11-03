<?php
// Template part: Final CTA
?>
<section class="py-20 bg-gradient-to-br from-[#f8fafc] to-[#e7f4f7]">
  <div class="container mx-auto px-4">
    <div class="grid lg:grid-cols-2 gap-16 items-center">
      <div class="space-y-8" data-aos="fade-right" data-aos-duration="800">
        <div>
          <h2 class="text-4xl font-bold text-[#25245f] mb-6">L'outil idéal pour votre établissement scolaire</h2>
          <p class="text-xl leading-relaxed text-gray-600"><span class="font-bold text-[#00a6e3]">Skweela</span> est l'outil idéal pour votre établissement scolaire. Il permet à tous les acteurs au sein de l'établissement de pouvoir collaborer dans un environnement sécurisé.</p>
        </div>
        <div class="flex flex-col sm:flex-row gap-4">
          <a href="<?php echo esc_url(home_url('/demo')); ?>" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl flex items-center gap-2">S'inscrire</a>
          <a href="<?php echo esc_url(home_url('/demo')); ?>" class="border-[#00a6e3] text-[#00a6e3] hover:bg-[#00a6e3] hover:text-white px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl flex items-center gap-2">Démo gratuite</a>
        </div>
      </div>

      <div class="relative" data-aos="fade-left" data-aos-duration="800">
        <div class="bg-white rounded-3xl shadow-2xl p-8 border border-gray-100 overflow-hidden">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/581a17a270591ca2452b8805beac4a3710013427.png'); ?>" alt="Skweela Dashboard on Laptop" class="w-full h-auto rounded-2xl" />
                  <!-- Floating elements -->
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
            <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
        </div>
      </div>
    </div>
  </div>
</section>
