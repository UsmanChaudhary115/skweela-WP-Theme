<?php
// Template part: Benefits Section (updated with blue cards for non-gradient parts)

$benefits = array(
  array(
    'title' => "Une nouvelle vision de la gestion scolaire",
    'description' => "Avec SKWEELA, la technologie se met au service de l’éducation. Admissions, examens, paiements, notifications ou emplois du temps : tout est synchronisé et accessible en quelques clics. Une solution intuitive, moderne et mobile qui redéfinit le fonctionnement des établissements scolaires.",
    'image' => 'Advantage_Section.jpeg',
    'buttonText' => "Je m'inscris"
  ),
  array(
    'title' => "Paiement de frais de scolarité en ligne",
    'description' => "Les parents peuvent choisir d'effectuer les paiements en ligne, par dépôt de chèque ou virement bancaire via un portail en ligne. Plus besoin de visiter l'école physiquement. Fini les retards et défauts de paiement : notre logiciel évite la perte de temps et empêche les frais de retard.",
    'image' => '9c392d09e295e6c514e19042d0a8245294dd507f.png',
    'buttonText' => "Je m'inscris"
  ),
  array(
    'title' => "Inscription en ligne",
    'description' => "Toujours préoccupé par les tracas liés aux systèmes d'admission manuels ? Avec SKWEELA, fini les nuits blanches à gérer admissions et réadmissions. Simplifiez et automatisez le processus dès aujourd'hui.",
    'image' => 'd681c6658e29892bfb832f63e10bbdb2a759715b.png',
    'buttonText' => "En savoir plus"
  ),
  array(
    'title' => "Gestion scolaire",
    'description' => "La gestion de votre établissement scolaire est au cœur de la plateforme SKWEELA. Une fonctionnalité robuste qui fournit des actions étape par étape pour configurer l'infrastructure de base avec des paramètres primaires.",
    'image' => '3e627f1a897cd2801056533dce3f8659b4e07e08.png',
    'buttonText' => "En savoir plus"
  ),
  array(
    'title' => "Notification par WhatsApp",
    'description' => "Informez les parents en un clic via WhatsApp : absences, retards, rappels de paiement, incidents, fermetures ou grèves. Notre système d'alerte rapide facilite la communication.",
    'image' => 'fda6a5a374a7a880ed41ad915bfe4e821f08a5ca.png',
    'buttonText' => "En savoir plus"
  ),
  array(
    'title' => "LMS et Cours en ligne",
    'description' => "SKWEELA Live Classes offre une qualité audio/vidéo optimale et une plateforme sécurisée pour mener des cours en ligne. Présence automatique, partage numérique fluide et interaction simple entre professeurs et élèves.",
    'image' => '23c67a68098967b4d254ed64da36faad6d148c11.png',
    'buttonText' => "Je m'inscris"
  )
);

// Images that should use gradient style
$gradient_items = array(
  'Advantage_Section.jpeg',
  'd681c6658e29892bfb832f63e10bbdb2a759715b.png',
  'fda6a5a374a7a880ed41ad915bfe4e821f08a5ca.png'
);

foreach ($benefits as $index => $benefit) :
  $use_gradient = in_array($benefit['image'], $gradient_items, true);
  $delay = number_format($index * 0.08, 2);
?>
  <?php if ($use_gradient) : ?>
    <!-- Gradient-style block -->
    <section class="py-20 relative overflow-hidden">
      <div class="absolute inset-0 bg-gradient-to-br from-[#00a6e3] via-[#094f85] to-[#25245f]"></div>
      <div class="absolute inset-0 opacity-10"
           style="background-image:url('data:image/svg+xml,%3Csvg width=&#39;100&#39; height=&#39;100&#39; viewBox=&#39;0 0 100 100&#39; xmlns=&#39;http://www.w3.org/2000/svg&#39;%3E%3Cg fill=&#39;white&#39; fill-opacity=&#39;0.1&#39;%3E%3Cpolygon points=&#39;50 0 60 40 100 50 60 60 50 100 40 60 0 50 40 40&#39;/%3E%3C/g%3E%3C/svg%3E');"></div>

      <div class="container mx-auto px-4 relative">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <!-- TEXT left -->
          <div class="space-y-8 z-10" data-aos="fade-left" data-aos-duration="800" style="transition-delay:<?php echo esc_attr($delay); ?>s;">
            <h3 class="text-4xl font-extrabold text-white"><?php echo esc_html($benefit['title']); ?></h3>
            <p class="text-lg leading-relaxed text-white/90"><?php echo esc_html($benefit['description']); ?></p>
            <a href="<?php echo esc_url(home_url('/demo')); ?>"
               class="inline-flex items-center gap-2 px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl
               <?php echo ($benefit['buttonText'] === "Je m'inscris") ? 'bg-[#d92d8a] hover:bg-[#c02577] text-white' : 'bg-white text-[#25245f] hover:bg-gray-100'; ?>">
              <?php echo esc_html($benefit['buttonText']); ?>
              <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"></path></svg>
            </a>
          </div>

          <!-- IMAGE right -->
          <div class="relative z-20" data-aos="fade-right" data-aos-duration="800" style="transition-delay:<?php echo esc_attr($delay); ?>s;">
            <div class="bg-white/10 backdrop-blur-md rounded-3xl p-6 border border-white/20 shadow-2xl relative overflow-visible">
              <div class="w-full h-[350px] bg-white/10 rounded-2xl flex items-center justify-center overflow-hidden">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $benefit['image']); ?>" alt="<?php echo esc_attr($benefit['title']); ?>" class="max-h-full max-w-full object-contain rounded-2xl" />
              </div>
              <!-- Floating circles -->
              <div class="absolute -top-6 -right-6 w-20 h-20 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
              <div class="absolute -bottom-6 -left-6 w-14 h-14 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

  <?php else : ?>
    <!-- White-style block with BLUE CARD behind text -->
    <section class="py-20 bg-white">
      <div class="container mx-auto px-4">
        <div class="grid lg:grid-cols-2 gap-16 items-center">
          <!-- IMAGE left -->
          <div class="relative order-1 lg:order-1">
            <div class="bg-white rounded-3xl p-6 shadow-2xl border border-gray-100 relative overflow-visible">
              <div class="w-full h-[300px] flex items-center justify-center overflow-hidden">
                <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/' . $benefit['image']); ?>" alt="<?php echo esc_attr($benefit['title']); ?>" class="max-h-full max-w-full object-contain rounded-2xl" />
              </div>
              <!-- Floating circles -->
              <div class="absolute -top-6 -right-6 w-16 h-16 bg-[#d92d8a]/10 rounded-full backdrop-blur-sm"></div>
              <div class="absolute -bottom-6 -left-6 w-10 h-10 bg-[#00a6e3]/10 rounded-full backdrop-blur-sm"></div>
            </div>
          </div>

          <!-- TEXT right inside BLUE CARD -->
          <div class="order-2 lg:order-2">
            <div class="bg-gradient-to-br from-[#00a6e3] via-[#094f85] to-[#25245f] p-8 rounded-3xl shadow-lg">
              <h3 class="text-3xl font-bold text-white mb-4"><?php echo esc_html($benefit['title']); ?></h3>
              <p class="text-lg leading-relaxed text-white/90 mb-6"><?php echo esc_html($benefit['description']); ?></p>
              <a href="<?php echo esc_url(home_url('/demo')); ?>" class="inline-flex items-center gap-2 px-6 py-2 rounded-md transition-all duration-200 bg-white text-[#25245f] hover:bg-gray-100 shadow-sm">
                <?php echo esc_html($benefit['buttonText']); ?>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  <?php endif; ?>
<?php endforeach; ?>
