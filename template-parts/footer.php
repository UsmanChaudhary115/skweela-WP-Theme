<?php
// Template Part: Footer Section
?>
</main>

<footer class="footer relative min-h-[320px] overflow-hidden text-white">
  <!-- Background (copied from hero) -->
  <div class="absolute inset-0 z-0">
    <img 
      src="https://images.unsplash.com/photo-1645363308298-3a949c8bfd86?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=M3w3Nzg4Nzd8MHwxfHNlYXJjaHwxfHx0ZWNobm9sb2d5JTIwZWR1Y2F0aW9uJTIwZGlnaXRhbCUyMGxlYXJuaW5nfGVufDF8fHx8MTc1NzY2NzE2NHww&ixlib=rb-4.1.0&q=80&w=1080"
      alt="Footer background"
      class="w-full h-full object-cover"
    />
    <div class="absolute inset-0 bg-gradient-to-br from-[#00a6e3] via-[#094f85] to-[#25245f] opacity-95"></div>
  </div>

  <!-- Glassmorphism Overlay -->
  <div class="absolute inset-0 backdrop-blur-sm bg-gradient-to-br from-white/10 to-transparent z-10"></div>

  <!-- Floating decorative blobs -->
  <div class="absolute top-10 left-12 w-72 h-72 bg-white/8 backdrop-blur-xl rounded-full blur-3xl animate-pulse z-5"></div>
  <div class="absolute bottom-12 right-12 w-96 h-96 bg-[#d92d8a]/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse z-5"></div>

  <div class="relative z-20">
    <div class="container mx-auto px-4 py-16">
      <!-- Newsletter (moved into footer) -->
      <div class="max-w-4xl mx-auto text-center mb-12">
        <h2 class="text-4xl font-bold text-white mb-6">S'inscrire à notre Newsletter</h2>
        <div class="flex flex-col sm:flex-row gap-4 max-w-lg mx-auto">
          <form action="#" method="post" class="flex flex-col sm:flex-row gap-4 w-full">
            <input
              type="email"
              name="newsletter_email"
              placeholder="Email"
              required
              class="flex-1 bg-white/95 border border-white/20 text-[#25245f] placeholder-[#25245f]/60 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-[#d92d8a]"
            />
            <button
              type="submit"
              class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl"
            >
              S'abonner
            </button>
          </form>
        </div>
      </div>

      <div class="grid md:grid-cols-2 lg:grid-cols-4 gap-8">

      <!-- Logo & Description -->
      <div class="space-y-6 aos-init" data-aos="fade-up" data-aos-duration="600">
        <div class="flex items-center space-x-4">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3f724d227b16c0cee490d763e72173d3e9b8c4dc.png'); ?>" alt="Skweela Logo" class="h-16 w-auto" />
        </div>
        <p class="text-white/90 leading-relaxed">
          Skweela est un logiciel de gestion scolaire disponible sur PC, Android et iOs.
        </p>
      </div>

      <!-- À Propos -->
      <div class="space-y-4 aos-init" data-aos="fade-up" data-aos-duration="600" data-aos-delay="100">
        <h4 class="text-lg font-semibold uppercase tracking-wide">À Propos</h4>
        <ul class="space-y-3">
          <li><a href="<?php echo home_url(); ?>" class="text-white/80 hover:text-white transition-colors">Accueil</a></li>
          <li><a href="#" class="text-white/80 hover:text-white transition-colors">À Propos de nous</a></li>
          <li><a href="<?php echo esc_url(home_url('/blog')); ?>" class="text-white/80 hover:text-white transition-colors">Blog</a></li>
        </ul>
      </div>

      <!-- Liens utiles -->
      <div class="space-y-4 aos-init" data-aos="fade-up" data-aos-duration="600" data-aos-delay="200">
        <h4 class="text-lg font-semibold uppercase tracking-wide">Liens utiles</h4>
        <ul class="space-y-3">
          <li><a href="<?php echo home_url('/privacy-policy'); ?>" class="text-white/80 hover:text-white transition-colors">Politique de confidentialités</a></li>
          <li><a href="<?php echo home_url('/conditions-generales'); ?>" class="text-white/80 hover:text-white transition-colors">Conditions générales</a></li>
          <li><a href="<?php echo home_url('/demo'); ?>" class="text-white/80 hover:text-white transition-colors">Démo gratuite</a></li>
        </ul>
      </div>

      <!-- Contact -->
      <div class="space-y-4 aos-init" data-aos="fade-up" data-aos-duration="600" data-aos-delay="300">
        <h4 class="text-lg font-semibold uppercase tracking-wide">Contact</h4>
        <ul class="space-y-4">
          <li class="flex items-start gap-3">
            <svg class="w-5 h-5 text-white/80 mt-1" fill="currentColor" viewBox="0 0 20 20">
              <path d="M10 2C6.14 2 3 5.14 3 9c0 5.25 7 9 7 9s7-3.75 7-9c0-3.86-3.14-7-7-7zM10 11.5A2.5 2.5 0 1 1 10 6.5a2.5 2.5 0 0 1 0 5z"/>
            </svg>
            <span class="text-white/80 text-sm leading-relaxed">
              36 Rue du Dam, Bruxelles 1000, Belgique 
            </span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="w-5 h-5 text-white/80" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2 3l16 14-2 2L0 5l2-2zm1.41 1.41L16.59 17.59l-1.18 1.18L2.23 4.59l1.18-1.18z"/>
            </svg>
            <span class="text-white/80">+32 498 41 87 56</span>
          </li>
          <li class="flex items-center gap-3">
            <svg class="w-5 h-5 text-white/80" fill="currentColor" viewBox="0 0 20 20">
              <path d="M2 3h16v14H2V3zm2 2v10h12V5H4zm1 1h10v2H5V6z"/>
            </svg>
            <span class="text-white/80">contact@skweela.com</span>
          </li>
        </ul>
      </div>

    </div>
  </div>
  <!-- Copyright bar (full-width pink band) -->
  <div class="w-full bg-[#d92d8a]">
    <div class="container mx-auto px-4 py-4">
      <div class="max-w-3xl mx-auto text-center">
        <p class="text-white font-semibold">
          &copy;<?php echo date('Y'); ?> Skweela — all rights reserved.
        </p>
      </div>
    </div>
  </div>
</footer>

<?php wp_footer(); ?>
</body>
</html>

  <!-- Floating WhatsApp action button -->
<a aria-label="Contact via WhatsApp" id="skweela-whatsapp-fab" class="skweela-whatsapp-fab" href="https://wa.me/212771242810" target="_blank" rel="noopener noreferrer">
  <!-- Compact WhatsApp icon: green circle + white phone glyph -->
  <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
    <circle cx="12" cy="12" r="12" fill="#25D366" />
    <path fill="#FFFFFF" d="M17.472 14.382c-.297-.149-1.758-.868-2.03-.967-.272-.099-.47-.149-.669.149-.198.297-.767.967-.94 1.165-.173.198-.347.223-.644.074-.297-.149-1.255-.463-2.39-1.475-.884-.788-1.48-1.761-1.652-2.059-.173-.297-.018-.458.13-.606.134-.133.297-.347.446-.52.149-.173.198-.297.298-.495.099-.198.05-.371-.025-.52-.074-.149-.669-1.612-.916-2.205-.242-.579-.487-.5-.669-.51l-.57-.01c-.198 0-.52.074-.793.371-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.095 3.2 5.076 4.487 0.709.306 1.261.489 1.692.627.71.227 1.357.195 1.87.118.57-.085 1.758-.719 2.006-1.413.248-.695.248-1.29.174-1.413-.074-.123-.269-.198-.566-.347z"/>
  </svg>
</a>