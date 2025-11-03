<?php
/**
 * Template Part: Hero Section
 */
?>

<section class="relative min-h-screen overflow-hidden">

  <!-- Background Image -->
  <div class="absolute inset-0 z-0">
    <img 
      src="https://images.unsplash.com/photo-1645363308298-3a949c8bfd86?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWNobm9sb2d5JTIwZWR1Y2F0aW9uJTIwZGlnaXRhbCUyMGxlYXJuaW5nfGVufDF8fHx8MTc1NzY2NzE2NHww&ixlib=rb-4.1.0&q=80&w=1080"
      alt="Education Technology Background"
      class="w-full h-full object-cover"
    />
    <div class="absolute inset-0 bg-gradient-to-br from-[#00a6e3] via-[#094f85] to-[#25245f] opacity-95"></div>
  </div>

  <!-- Glassmorphism Overlay -->
  <div class="absolute inset-0 backdrop-blur-sm bg-gradient-to-br from-white/10 to-transparent z-10"></div>

  <!-- Content -->
  <div class="relative z-20 container mx-auto px-4 min-h-screen flex items-center">
    <div class="grid lg:grid-cols-2 gap-12 items-center w-full">

      <!-- Left Content -->
      <div 
        class="text-white space-y-8"
        data-aos="fade-right"
        data-aos-duration="800"
      >
        <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
          <span class="block">SKWEELA</span>
          <span class="block">La plateforme de gestion</span>
          <span class="block">scolaire clé en main</span>
        </h1>

        <p class="text-xl leading-relaxed text-white/90 max-w-xl">
          <span class="font-semibold">Skweela</span> est l'outil idéal pour votre établissement scolaire. 
          Il permet à tous les acteurs au sein de l'établissement de pouvoir collaborer 
          dans un environnement sécurisé.
        </p>

        <div class="flex flex-col sm:flex-row gap-4">
          <a 
            href="<?php echo esc_url(home_url('/demo')); ?>"
            class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-2xl flex items-center gap-2"
          >
            S'inscrire
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
          </a>

          <a 
            href="<?php echo esc_url(home_url('/demo')); ?>"
            class="bg-white/10 backdrop-blur-md border border-white/30 text-white hover:bg-white/20 px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl flex items-center gap-2"
          >
            Démo gratuite
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h1m4 0h1m-6 4h8m-9 5a12 12 0 0112 0m-12 0V9a12 12 0 0112 0v10.5" />
            </svg>
          </a>
        </div>
      </div>

      <!-- Right Content -->
      <div 
        class="relative"
        data-aos="fade-left"
        data-aos-duration="800"
      >
        <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl relative">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/16e4f492531c6b9979848c45a1d4266ce9cc8846.png'); ?>" alt="Skweela Platform on Multiple Devices" class="w-full h-auto rounded-2xl image-zoom-hover" />

          <!-- Floating elements -->
          <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
          <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
        </div>
      </div>
    </div>
  </div>

  <!-- Scroll Indicator -->
  <div class="absolute bottom-8 left-1/2 transform -translate-x-1/2 z-20">
    <div class="w-6 h-10 border-2 border-white/50 rounded-full flex justify-center animate-scroll-indicator">
      <div class="w-1 h-3 bg-white/70 rounded-full mt-2 animate-scroll-dot"></div>
    </div>
  </div>
</section>
