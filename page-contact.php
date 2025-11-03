<?php
/* Template Name: Contact */
//get_header();
?>

<style>
/* ===== Motion Replacements ===== */
@keyframes floatY1 {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-10px); }
}
@keyframes floatY2 {
  0%, 100% { transform: translateY(10px); }
  50% { transform: translateY(-15px); }
}
@keyframes floatY3 {
  0%, 100% { transform: translateY(-15px); }
  50% { transform: translateY(15px); }
}
@keyframes fadeUp {
  from { opacity: 0; transform: translateY(30px); }
  to { opacity: 1; transform: translateY(0); }
}

/* ===== Floating Elements ===== */
.float-1 {
  animation: floatY1 4s ease-in-out infinite;
}
.float-2 {
  animation: floatY2 5s ease-in-out infinite;
  animation-delay: 1s;
}
.float-3 {
  animation: floatY3 6s ease-in-out infinite;
  animation-delay: 2s;
}

/* ===== Fade-in Animation ===== */
.fade-up {
  opacity: 0;
  transform: translateY(30px);
  animation: fadeUp 1s ease forwards;
}
.fade-up.delay-1 { animation-delay: 0.2s; }
.fade-up.delay-2 { animation-delay: 0.4s; }
.fade-up.delay-3 { animation-delay: 0.6s; }

</style>
<?php get_template_part('template-parts/header');?>
<div class="min-h-screen">

  <!-- Hero Section -->
  <section class="relative bg-gradient-to-br from-[#00a6e3] via-[#25245f] to-[#d92d8a] min-h-[60vh] flex items-center justify-center overflow-hidden">

    <!-- Glassy Backgrounds -->
    <div class="absolute inset-0">
      <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse"></div>
      <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#d92d8a]/20 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-1000"></div>
      <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-[#00a6e3]/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-500"></div>
    </div>

    <!-- Floating bubbles -->
    <div class="absolute top-32 left-20 w-4 h-4 bg-white/30 rounded-full backdrop-blur-md float-1"></div>
    <div class="absolute top-40 right-32 w-6 h-6 bg-[#d92d8a]/30 rounded-full backdrop-blur-md float-2"></div>
    <div class="absolute bottom-32 left-32 w-8 h-8 bg-[#00a6e3]/20 rounded-full backdrop-blur-md float-3"></div>

    <div class="container mx-auto px-4 relative z-10 text-center text-white">
      <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6 fade-up delay-1">
        Contactez-nous !
      </h1>
      <p class="text-xl leading-relaxed text-white/90 max-w-3xl mx-auto fade-up delay-2">
        Une question ? Une préoccupation ? Un site suggéré ? N'hésitez pas laisser un message et on s'en occupera !
      </p>
      <div class="mt-8 fade-up delay-3">
        <a href="#" class="inline-block bg-[#d92d8a] hover:bg-[#c21e7a] text-white px-8 py-3 rounded-full transition-all duration-300 hover:scale-105 shadow-lg">
          Plus d'informations
        </a>
      </div>
    </div>
  </section>

  <!-- Contact Content -->
  <section class="py-20 bg-gradient-to-br from-[#f8fafc] to-[#e2e8f0]">
    <div class="container mx-auto px-4 max-w-7xl">
      <div class="grid lg:grid-cols-2 gap-12 items-start">

        <!-- Left Column -->
        <div class="space-y-8" data-aos="fade-right" data-aos-duration="800">
          <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/50">
            <h3 class="text-2xl font-bold text-[#010433] mb-4">Nos bureaux</h3>
            <p class="text-gray-600 leading-relaxed">36 Rue du Dam, Bruxelles 1000, Belgique </p>
            <p class="text-gray-600 leading-relaxed">+32 498 41 87 56</p>
            <br>
            <p class="text-gray-600 leading-relaxed">82 Bd Abdelmoumen, Casablanca 20250, Maroc </p>
            <p class="text-gray-600 leading-relaxed">+212 771242810</p>
          </div>

          <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/50">
            <h3 class="text-2xl font-bold text-[#010433] mb-4">Laissez-nous un message</h3>
            <p class="text-gray-600 mb-1">📞 +32 498 41 87 56</p>
            <p class="text-gray-600">✉️ contact@skweela.com</p>
          </div>

          <div class="bg-white/80 backdrop-blur-xl rounded-2xl p-8 shadow-xl border border-white/50 max-w-md mx-auto">
            <h3 class="text-2xl font-bold text-[#010433] mb-6">Suivez-nous !</h3>
            <div class="flex gap-4">
              <a href="#" aria-label="Facebook"
                style="background-color:#3b5998"
                class="w-12 h-12 flex items-center justify-center rounded-full text-white font-bold hover:scale-110 transition-transform shadow-lg">f</a>

              <a href="#" aria-label="Instagram"
                style="background-color:#e1306c"
                class="w-12 h-12 flex items-center justify-center rounded-full text-white font-bold hover:scale-110 transition-transform shadow-lg">@</a>

              <a href="#" aria-label="Twitter"
                style="background-color:#1da1f2"
                class="w-12 h-12 flex items-center justify-center rounded-full text-white font-bold hover:scale-110 transition-transform shadow-lg">t</a>

              <a href="#" aria-label="LinkedIn"
                style="background-color:#0077b5"
                class="w-12 h-12 flex items-center justify-center rounded-full text-white font-bold hover:scale-110 transition-transform shadow-lg">in</a>
            </div>
          </div>
        </div>

        <!-- Right Column (Form) -->
        <div class="bg-white/90 backdrop-blur-xl rounded-2xl p-8 shadow-2xl border border-white/50"  data-aos="fade-left" data-aos-duration="800" data-aos-delay="200">
          <form action="<?php echo admin_url('admin-post.php'); ?>" method="POST" class="space-y-6">
            <input type="hidden" name="action" value="handle_contact_form">

            <div class="grid md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Prénom *</label>
                <input type="text" name="prenom" required class="w-full px-4 py-3 border rounded-lg">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nom</label>
                <input type="text" name="nom" class="w-full px-4 py-3 border rounded-lg">
              </div>
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Email *</label>
              <input type="email" name="email" required class="w-full px-4 py-3 border rounded-lg">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Établissement</label>
              <input type="text" name="etablissement" class="w-full px-4 py-3 border rounded-lg">
            </div>

            <div>
              <label class="block text-sm font-medium text-gray-700 mb-2">Message *</label>
              <textarea name="message" rows="5" required class="w-full px-4 py-3 border rounded-lg"></textarea>
            </div>

            <button type="submit" class="w-full bg-[#d92d8a] text-white py-3 rounded-lg">Envoyer</button>
          </form>
        </div>

      </div>
    </div>
  </section>

  <!-- Map Section -->
  <section class="py-20 bg-white">
  <div class="container mx-auto px-4 max-w-6xl" data-aos="fade-up" data-aos-duration="800">
    <!-- Section Header -->
    <div class="text-center mb-12">
      <h2 class="text-4xl font-bold text-[#010433] mb-6">Notre localisation</h2>
      <p class="text-lg text-gray-600 max-w-3xl mx-auto">
        Retrouvez-nous à Casablanca pour discuter de vos besoins en gestion scolaire.
      </p>
    </div>

    <!-- Address -->
    <div class="text-center mb-6">
      <p class="font-medium text-[#010433] text-lg">82 Bd Abdelmoumen</p>
      <p class="text-gray-600 text-sm">Casablanca 20250, Maroc</p>
    </div>

    <!-- Map -->
    <div class="bg-gray-200 rounded-2xl overflow-hidden shadow-xl h-[450px] relative">
      <iframe
        src="https://www.google.com/maps?q=82+Bd+Abdelmoumen,+Casablanca&output=embed"
        width="100%"
        height="100%"
        style="border:0;"
        allowfullscreen="true"
        loading="lazy"
        referrerpolicy="no-referrer-when-downgrade"
      ></iframe>
    </div>

    </div>
  </section>

  <!-- Footer -->
  <?php get_template_part('template-parts/footer'); ?>

</div>
