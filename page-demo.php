<?php
/* Template Name: Demo */
//get_header();
?>
<?php get_template_part('template-parts/header');?>
<!-- Demo Hero Section -->
<section class="relative bg-gradient-to-br from-[#00a6e3] via-[#25245f] to-[#d92d8a] min-h-screen flex items-center justify-center overflow-hidden">

  <!-- Glassmorphism Background -->
  <div class="absolute inset-0">
    <div class="absolute top-20 left-10 w-72 h-72 bg-white/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse"></div>
    <div class="absolute bottom-20 right-10 w-96 h-96 bg-[#d92d8a]/20 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-1000"></div>
    <div class="absolute top-1/2 left-1/2 transform -translate-x-1/2 -translate-y-1/2 w-[600px] h-[600px] bg-[#00a6e3]/10 backdrop-blur-xl rounded-full blur-3xl animate-pulse delay-500"></div>
  </div>

  <!-- Floating Elements -->
  <div class="absolute top-32 left-20 w-4 h-4 bg-white/30 rounded-full backdrop-blur-md float-y"></div>
  <div class="absolute top-40 right-32 w-6 h-6 bg-[#d92d8a]/30 rounded-full backdrop-blur-md float-y-delay-1"></div>
  <div class="absolute bottom-32 left-32 w-8 h-8 bg-[#00a6e3]/20 rounded-full backdrop-blur-md float-y-delay-2"></div>

  <div class="container mx-auto px-4 relative z-10 py-20">
    <div class="max-w-4xl mx-auto text-center text-white mb-12" data-aos="fade-up">
      <h1 class="text-5xl lg:text-6xl font-bold leading-tight mb-6">
        Démo gratuite
      </h1>
      <p class="text-xl leading-relaxed text-white/90 max-w-3xl mx-auto">
        Découvrez toutes les fonctionnalités de Skweela avec une démonstration personnalisée pour votre établissement.
      </p>
    </div>

    <!-- Demo Form -->
    <section class="min-h-screen flex flex-col justify-center items-center bg-gray-50 px-6 py-20" style="background: none;">
      <div class="bg-white rounded-2xl p-8 shadow-2xl border border-gray-200 max-w-3xl w-full" data-aos="fade-up" data-aos-delay="200">

        <!-- ✅ Form starts here -->
        <form method="POST" action="<?php echo admin_url('admin-post.php'); ?>" class="space-y-6">
          <input type="hidden" name="action" value="handle_demo_form">

          <div>
            <label for="nomEtablissement" class="block text-sm font-medium text-gray-700 mb-2">Nom de l'établissement</label>
            <input type="text" name="nomEtablissement" id="nomEtablissement" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="adresse" class="block text-sm font-medium text-gray-700 mb-2">Adresse</label>
            <input type="text" name="adresse" id="adresse" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="telephone" class="block text-sm font-medium text-gray-700 mb-2">Téléphone</label>
            <input type="tel" name="telephone" id="telephone" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="ville" class="block text-sm font-medium text-gray-700 mb-2">Ville</label>
            <input type="text" name="ville" id="ville" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="personneContact" class="block text-sm font-medium text-gray-700 mb-2">Personne à contacter</label>
            <input type="text" name="personneContact" id="personneContact" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label>
            <input type="email" name="email" id="email" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="nombreEleves" class="block text-sm font-medium text-gray-700 mb-2">Nombre d'élèves</label>
            <input type="text" name="nombreEleves" id="nombreEleves" required class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent">
          </div>

          <div>
            <label for="message" class="block text-sm font-medium text-gray-700 mb-2">Message</label>
            <textarea name="message" id="message" rows="5" class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-[#00a6e3] focus:border-transparent resize-none"></textarea>
          </div>

          <div>
            <button type="submit" name="submit_demo_form" class="w-full bg-[#d92d8a] hover:bg-[#c02577] text-white py-4 px-6 rounded-lg transition-all duration-300 hover:scale-[1.02] hover:shadow-lg">
              Envoyer
            </button>
          </div>
        </form>
        <!-- ✅ Form ends here -->

      </div>
    </section>
  </div>
</section>

<!-- Footer -->
<?php get_template_part('template-parts/footer') ?>
