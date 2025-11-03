<?php
/* Template Name: Features */
//get_header();
?>

<!-- AOS Animation Library -->
<link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
document.addEventListener("DOMContentLoaded", () => {
  AOS.init({
    duration: 800,
    once: true,
    easing: "ease-in-out",
  });
});
</script>

<style>
/* ========== GLOBAL ========== */
body {
  font-family: "Poppins", sans-serif;
  color: #010433;
  overflow-x: hidden;
}
.container1 {  
    width: 90%;
    margin: 0 auto;
}
section {
  padding: 100px 0;
  position: relative;
}

/* ===== Buttons ===== */
.btn {
  display: inline-flex;
  align-items: center;
  justify-content: center;
  gap: 8px;
  font-weight: 600;
  border-radius: 12px;
  padding: 14px 30px;
  text-decoration: none;
  transition: all 0.3s ease;
}
.btn-primary {
  background: #d92d8a;
  color: #fff;
}
.btn-primary:hover {
  background: #c02577;
  transform: scale(1.05);
  box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
}
.btn-outline {
  background: rgba(255, 255, 255, 0.1);
  border: 1px solid rgba(255, 255, 255, 0.3);
  color: #fff;
}
.btn-outline:hover {
  background: rgba(255, 255, 255, 0.2);
  transform: scale(1.05);
}

/* ===== Floating Animation ===== */
@keyframes floatY {
  0%, 100% { transform: translateY(0); }
  50% { transform: translateY(-15px); }
}

/* ===== Floating Circles (Fixed Blur) ===== */
.float-circle {
  position: absolute;
  border-radius: 50%;
  opacity: 0.8;
  filter: none;
  mix-blend-mode: lighten;
  animation: floatY 6s ease-in-out infinite;
}
.float1 {
  width: 120px;
  height: 120px;
  background: rgba(217,45,138,0.25);
  top: -60px;
  right: -60px;
}
.float2 {
  width: 100px;
  height: 100px;
  background: rgba(0,166,227,0.25);
  bottom: -40px;
  left: -40px;
}

/* ========== FEATURES ========== */
.features {
  background: #fff;
  text-align: center;
}
.features-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
  gap: 2rem;
  margin-top: 4rem;
}
.feature-card {
  background: #fff;
  border-radius: 20px;
  padding: 2rem;
  box-shadow: 0 4px 20px rgba(0,0,0,0.08);
  transition: all 0.3s ease;
}
.feature-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 10px 30px rgba(0,0,0,0.15);
}
.feature-icon {
  width: 60px;
  height: 60px;
  background: linear-gradient(135deg, #00a6e3, #d92d8a);
  border-radius: 14px;
  margin: 0 auto 1.5rem;
}

/* ========== GRADIENT SECTIONS ========== */
.gradient-box {
  background: linear-gradient(135deg, #00a6e3, #094f85, #25245f);
  color: #fff;
  border-radius: 24px;
  padding: 2rem;
  box-shadow: 0 10px 30px rgba(0,0,0,0.3);
}

/* ========== RESPONSIVE ========== */
@media(max-width: 768px) {
  .hero h1 { font-size: 2.4rem; }
  .hero-content { grid-template-columns: 1fr; text-align: center; }
  .hero-image { margin-top: 2rem; }
}
</style>

<?php get_template_part('template-parts/header');?>
<!-- ========== HERO SECTION ========== -->
<section class="relative overflow-hidden py-24 md:py-32 lg:py-40">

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
  <div class="relative z-20 container mx-auto px-6 md:px-10">
    <div class="grid lg:grid-cols-2 gap-12 items-center">

      <!-- Left Content -->
      <div data-aos="fade-right" class="text-white space-y-6"> 
        <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold leading-tight">
          DÉCOUVREZ SKWEELA<br>GESTION ACADÉMIQUE<br>COMPLÈTE
        </h1> 
        <p class="text-lg md:text-xl leading-relaxed text-white/90">
          Une plateforme moderne et intuitive pour révolutionner la gestion de votre établissement scolaire. 
          Découvrez toutes nos fonctionnalités avancées dans un environnement sécurisé et collaboratif.
        </p>
      </div>

      <!-- Right Content -->
      <div data-aos="fade-left" data-aos-duration="800" class="relative flex justify-center lg:justify-end">
        <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl relative max-w-[500px]">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/8a5d67ac0f400cdcfb91b877cae3c32e0c918418.png'); ?>" 
               alt="Skweela Platform on Multiple Devices" 
               class="w-full h-auto rounded-2xl image-zoom-hover" />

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



<!-- ========== FEATURES GRID ========== -->
<section class="features" data-aos="fade-up">
  <div class="container1">
    <h2 class="text-4xl font-bold text-[#010433] mb-6">Fonctionnalités de SKWEELA</h2>
    <p class="text-lg text-gray-600 max-w-3xl mx-auto leading-relaxed">Découvrez notre suite complète d'outils de gestion scolaire conçue pour simplifier et automatiser tous les processus administratifs de votre établissement éducatif.</p>
    <div class="features-grid">
      <div class="feature-card" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-icon"></div>
        <h3>Inscription en ligne</h3>
        <p>Système d'inscription numérique complet avec suivi et notifications en temps réel.</p>
      </div>
      <div class="feature-card" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-icon"></div>
        <h3>Gestion classe</h3>
        <p>Organisation complète des classes et emplois du temps automatisés.</p>
      </div>
      <div class="feature-card" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-icon"></div>
        <h3>Gestion scolaire</h3>
        <p>Administration globale avec tableaux de bord et reporting stratégique.</p>
      </div>
      <div class="feature-card" data-aos="fade-up" data-aos-delay="400">
        <div class="feature-icon"></div>
        <h3>Frais scolaires</h3>
        <p>Facturation, paiements sécurisés et suivi automatique des transactions.</p>
      </div>
    </div>
  </div>
</section>
<!-- ========== SIMPLIFY SECTION ========== -->
<section class="simplify" style="color: #fff;">
  <div class="container1" data-aos="fade-up">
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem; align-items: center;">
      
      <!-- Left Gradient Box -->
      <div class="gradient-box" data-aos="fade-right">
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">
          SKWEELA  Simplifiez la gestion de votre école
        </h3>
        <p style="font-size: 1.1rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
          Notre plateforme centralise tous les aspects de la gestion scolaire pour une efficacité maximale et une administration simplifiée.
        </p>

        <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 8px; height: 8px; background: #d92d8a; border-radius: 50%;"></span> Carnet des notes
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 8px; height: 8px; background: #d92d8a; border-radius: 50%;"></span> Gestion
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 8px; height: 8px; background: #d92d8a; border-radius: 50%;"></span> Examens et devoirs
          </li>
          <li style="display: flex; align-items: center; gap: 10px;">
            <span style="width: 8px; height: 8px; background: #d92d8a; border-radius: 50%;"></span> Présence
          </li>
        </ul>

        <a href="#" class="btn btn-primary">En savoir plus
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
      </div>

      <!-- Right Image -->
      <div data-aos="fade-left" style="position: relative;">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/3e627f1a897cd2801056533dce3f8659b4e07e08.png" alt="Ecosystem" style="width: 100%; border-radius: 20px;">
        <div class="float-circle" style="width: 100px; height: 100px; background: rgba(217,45,138,0.25); top: -40px; right: -40px; position: absolute; animation: floatY 6s ease-in-out infinite;"></div>
        <div class="float-circle" style="width: 70px; height: 70px; background: rgba(0,166,227,0.25); bottom: -40px; left: -40px; position: absolute; animation: floatY 6s ease-in-out infinite;"></div>
      </div>
    </div>
  </div>
</section>


<!-- ========== ALL-IN-ONE SECTION ========== -->
<section style="background: linear-gradient(135deg, #00a6e3, #25245f); color: #fff;">
  <div class="container1" data-aos="fade-up">
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem; align-items: center;">
      
      <!-- Image -->
      <div data-aos="fade-right" style="position: relative;">
        <div style="background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); border-radius: 24px; padding: 2rem;">
          <img src="<?php echo get_template_directory_uri(); ?>/assets/images/f8af1918abdc2aaa2077d43153cc24f9a532155d.png" alt="All in One" style="width: 100%; border-radius: 20px;">
        </div>
      </div>

      <!-- Content -->
      <div data-aos="fade-left">
        <h2 style="font-size: 2.8rem; font-weight: 700; margin-bottom: 1rem;">SKWEELA  La solution tout-en-un</h2>
        <p style="font-size: 1.1rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
          Une plateforme unifiée qui répond à tous vos besoins de gestion scolaire dans un environnement intégré.
        </p>

        <div style="display: grid; gap: 1.5rem;">
          <div data-aos="fade-up" data-aos-delay="100" style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="width: 10px; height: 10px; background: #d92d8a; border-radius: 50%; margin-top: 6px;"></span>
            <div>
              <h4 style="font-weight: 600;">Planification sur 360°</h4>
              <p>Vision globale et outils de planification avancés pour une gestion optimisée.</p>
            </div>
          </div>
          <div data-aos="fade-up" data-aos-delay="200" style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="width: 10px; height: 10px; background: #d92d8a; border-radius: 50%; margin-top: 6px;"></span>
            <div>
              <h4 style="font-weight: 600;">Présence simplifiée</h4>
              <p>Système de suivi d'assiduité moderne avec notifications automatiques.</p>
            </div>
          </div>
          <div data-aos="fade-up" data-aos-delay="300" style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="width: 10px; height: 10px; background: #d92d8a; border-radius: 50%; margin-top: 6px;"></span>
            <div>
              <h4 style="font-weight: 600;">E-bibliothèque</h4>
              <p>Médiathèque numérique complète avec gestion des ressources pédagogiques.</p>
            </div>
          </div>
          <div data-aos="fade-up" data-aos-delay="400" style="display: flex; align-items: flex-start; gap: 10px;">
            <span style="width: 10px; height: 10px; background: #d92d8a; border-radius: 50%; margin-top: 6px;"></span>
            <div>
              <h4 style="font-weight: 600;">Ressources humaines</h4>
              <p>Gestion complète du personnel enseignant et administratif.</p>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>


<!-- ========== SERVER SECTION ========== -->
<section style="background: #fff; color: #010433;">
  <div class="container1" data-aos="fade-up">
    <div class="text-center mb-12">
      <h2 style="font-size: 2.8rem; font-weight: 700; margin-bottom: 1rem;">SKWEELA  Le serveur numérique de votre école</h2>
      <p style="max-width: 700px; margin: 0 auto; color: #555; font-size: 1.1rem;">
        Centralisez toutes vos données scolaires sur une plateforme cloud sécurisée, accessible partout et à tout moment.
      </p>
    </div>

    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem; align-items: center;">
      <!-- Content -->
      <div data-aos="fade-right">
        <div style="display: grid; gap: 1.5rem;">
          <div class="server-item" data-aos="fade-up" style="background: #f8fafc; border-radius: 16px; padding: 1.5rem; transition: 0.3s;">
            <h4 style="font-weight: 700;">Tout est géré simplement</h4>
            <p>Interface intuitive qui simplifie toutes vos tâches administratives quotidiennes.</p>
          </div>
          <div class="server-item" data-aos="fade-up" data-aos-delay="100" style="background: #f8fafc; border-radius: 16px; padding: 1.5rem;">
            <h4 style="font-weight: 700;">Français</h4>
            <p>Solution entièrement en français, adaptée au système éducatif francophone.</p>
          </div>
          <div class="server-item" data-aos="fade-up" data-aos-delay="200" style="background: #f8fafc; border-radius: 16px; padding: 1.5rem;">
            <h4 style="font-weight: 700;">Virtuel</h4>
            <p>Accès cloud depuis n'importe où, sur tous vos appareils connectés.</p>
          </div>
          <div class="server-item" data-aos="fade-up" data-aos-delay="300" style="background: #f8fafc; border-radius: 16px; padding: 1.5rem;">
            <h4 style="font-weight: 700;">Transport</h4>
            <p>Module de gestion du transport scolaire avec suivi GPS en temps réel.</p>
          </div>
        </div>
      </div>

      <!-- Image -->
      <div data-aos="fade-left" style="position: relative;">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/bea22b47e84ecfba62f403e9d8a99d6b33b8b010.png" alt="Server" style="width: 100%; border-radius: 20px;">
        <div class="float-circle" style="width: 100px; height: 100px; background: rgba(0,166,227,0.25); top: -40px; right: -40px; position: absolute; animation: floatY 6s ease-in-out infinite;"></div>
        <div class="float-circle" style="width: 80px; height: 80px; background: rgba(217,45,138,0.25); bottom: -40px; left: -40px; position: absolute; animation: floatY 6s ease-in-out infinite;"></div>
      </div>
    </div>
  </div>
</section>


<!-- ========== MOBILE MANAGEMENT SECTION ========== -->
<section style="background: #fff; color: #010433;">
  <div class="container1" data-aos="fade-up">
    <div class="grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(400px, 1fr)); gap: 3rem; align-items: center;">
      
      <!-- Image -->
      <div data-aos="fade-right" style="position: relative; display: flex; justify-content: center;">
        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/2ef9e6d3d98dc1667218031005a98cc66a80144a.png" alt="Mobile Login" style="width: 100%; max-width: 400px; border-radius: 20px;">
      </div>

      <!-- Content -->
      <div data-aos="fade-left" class="gradient-box">
        <h3 style="font-size: 2rem; font-weight: 700; margin-bottom: 1rem;">Gestion scolaire moderne et efficace</h3>
        <p style="font-size: 1.1rem; color: rgba(255,255,255,0.9); margin-bottom: 2rem;">
          Révolutionnez votre façon de gérer votre établissement avec nos outils modernes et intuitifs, disponibles sur tous vos appareils.
        </p>

        <ul style="list-style: none; padding: 0; margin-bottom: 2rem;">
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Sms & mails intégrés
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Interface moderne et intuitive
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Site internet et CMS
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Sécurité avancée
          </li>
          <li style="display: flex; align-items: center; gap: 10px; margin-bottom: 1rem;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Support 24/7
          </li>
          <li style="display: flex; align-items: center; gap: 10px;">
            <span style="width: 16px; height: 16px; background: #d92d8a; border-radius: 50%;"></span> Mises à jour automatiques
          </li>
        </ul>

        <a href="#" class="btn btn-primary">Découvrir toutes les fonctionnalités
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" />
            </svg>
        </a>
      </div>
    </div>
  </div>
</section>

  <?php get_template_part('template-parts/footer') ?>
