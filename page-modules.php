<?php
/* Template Name: Modules */
//get_header();
$counter = 1;
?>
<style>


  /* Modules Hero */
  .modules-hero {
    position: relative;
    min-height: 92vh;
    overflow: hidden;
  }

  .modules-hero img { object-fit: cover; }

  .image-zoom-hover { transition: transform .3s ease; }
  .image-zoom-hover:hover { transform: scale(1.03); }

  .animate-float-slow { animation: floatY 4s ease-in-out infinite; }
  .animate-float-slower { animation: floatYAlt 5s ease-in-out infinite; }
  @keyframes floatY { 0%{transform:translateY(0);}50%{transform:translateY(-18px);}100%{transform:translateY(0);} }
  @keyframes floatYAlt { 0%{transform:translateY(0);}50%{transform:translateY(14px);}100%{transform:translateY(0);} }

  .animate-scroll-indicator { animation: bounce 2s infinite; }
  .animate-scroll-dot { animation: scrollY 2s infinite; }
  @keyframes scrollY { 0%{transform:translateY(0);opacity:1;}50%{transform:translateY(10px);opacity:0.6;}100%{transform:translateY(0);opacity:1;} }

  @keyframes bounce { 0%, 100% { transform: translateY(0);} 50% { transform: translateY(6px);} }

  

  /* Utility container */
  .container1 {
    width: 100%; 
    margin: 0 auto;
    padding: 0 16px;
    box-sizing: border-box;
  }

  /* ===== HERO ===== */
  .hero { position: relative; min-height: 92vh; overflow: hidden; display:block; }
  .hero-bg { position:absolute; inset:0; z-index:0; overflow:hidden; }
  .hero-bg-img { width:100%; height:100%; object-fit:cover; display:block; filter: saturate(0.95) contrast(0.95); }
  .hero-gradient { position:absolute; inset:0; background: linear-gradient(135deg, rgba(0,166,227,0.85), rgba(9,79,133,0.85) 50%, rgba(37,36,95,0.95)); mix-blend-mode:multiply; }
  .hero-overlay { position:absolute; inset:0; backdrop-filter: blur(8px); background: linear-gradient(180deg, rgba(255,255,255,0.06), rgba(255,255,255,0)); z-index:1; }

  /* hero content */
  .hero-content { position:relative; z-index:2; min-height:92vh; display:flex; align-items:center; padding: 60px 0; }
  .hero-grid { display:grid; grid-template-columns: 1fr 520px; gap:36px; align-items:center; width:100%; }
  .hero-left { color: #fff; }
  .hero-title { font-size: 44px; line-height: 1.02; font-weight:800; margin:0 0 18px; }
  .hero-title span { display:block; }
  .hero-sub { font-size:18px; max-width:760px; color: rgba(255,255,255,0.92); margin-bottom:18px; }
  .hero-cta { display:flex; gap:12px; flex-wrap:wrap; }

  /* buttons */
  .btn { display:inline-flex; align-items:center; gap:8px; padding:10px 20px; border-radius:10px; text-decoration:none; font-weight:600; cursor:pointer; }
  .btn-primary { background:#d92d8a; color:#fff; box-shadow: 0 10px 30px rgba(217,45,138,0.16); transition: transform .22s ease, box-shadow .22s ease, background .18s ease; border: none; }
  .btn-primary:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(0,0,0,0.18); background:#c02577; }
  .btn-outline { background: rgba(255,255,255,0.08); color:#fff; border: 1px solid rgba(255,255,255,0.16); }
  .btn-outline:hover { transform: translateY(-4px); background: rgba(255,255,255,0.12); }

  /* device card */
  .device-card { position: relative; padding:20px; border-radius:24px; background: rgba(255,255,255,0.06); backdrop-filter: blur(6px); box-shadow: 0 30px 80px rgba(2,6,23,0.6); border: 1px solid rgba(255,255,255,0.08); overflow:hidden; }
  .device-img { width:100%; height:auto; border-radius:16px; display:block; }

  /* floating blobs */
  .float-blob { position:absolute; border-radius:999px; filter: blur(0); }
  .blob-1 { top:-28px; right:-28px; width:120px; height:120px; background: rgba(217,45,138,0.14); animation: floatY 4s ease-in-out infinite; }
  .blob-2 { bottom:-18px; left:-28px; width:72px; height:72px; background: rgba(0,166,227,0.12); animation: floatYAlt 3s ease-in-out infinite; }

  /* scroll indicator */
  .hero-scroll { position:absolute; left:50%; bottom:28px; transform:translateX(-50%); z-index:3; }
  .scroll-outer { width:28px; height:44px; border-radius:16px; border:2px solid rgba(255,255,255,0.42); display:flex; align-items:flex-start; justify-content:center; padding-top:6px; }
  .scroll-dot { width:6px; height:12px; background:rgba(255,255,255,0.75); border-radius:4px; animation: scrollY 2s infinite; }

  /* ===== Section base ===== */
  .section { padding:72px 0; position:relative; }
  .white-section { background:#fff; }
  .pattern-section { background: linear-gradient(180deg,#f8fafc,#e6eef7); }

  /* panels */
  .panel { padding:28px; box-sizing:border-box; }
  .panel-gradient { background: linear-gradient(135deg, #00a6e3 0%, #094f85 50%, #25245f 100%); color:#fff; border-radius:20px; padding:34px; box-shadow: 0 30px 60px rgba(2,6,23,0.2); }
  .panel-gradient h3, .panel-gradient h2 { margin-top:0; }

  /* media cards */
  .media-panel { display:flex; align-items:center; justify-content:center; }
  .media-card { background:#fff; border-radius:18px; padding:20px; box-shadow: 0 18px 60px rgba(2,6,23,0.15); border:1px solid rgba(0,0,0,0.04); position:relative; transition: transform .28s ease; }
  .media-card.hover, .media-card:hover { transform: translateY(-6px) scale(1.02); }
  .media-card img { width:100%; height:auto; display:block; border-radius:12px; }

  /* two column layout */
  .two-col { display:grid; grid-template-columns: 1fr 1fr; gap:36px; align-items:center; }
  .reverse-on-mobile { grid-auto-flow:row; }
  @media (max-width:900px){ .two-col, .hero-grid { grid-template-columns: 1fr; } .reverse-on-mobile { display:block; } }

  /* cards grid */
  .cards-grid { display:grid; grid-template-columns: repeat(4,1fr); gap:20px; }
  @media (max-width:1100px){ .cards-grid { grid-template-columns: repeat(2,1fr); } }
  @media (max-width:600px){ .cards-grid { grid-template-columns: 1fr; } }

  /* card styles */
  .card { background:#fff; padding:26px; border-radius:16px; box-shadow: 0 12px 30px rgba(2,6,23,0.06); display:flex; flex-direction:column; align-items:center; text-align:center; transition: transform .22s ease, box-shadow .22s ease; }
  .card:hover, .card.hover { transform: translateY(-8px); box-shadow: 0 24px 50px rgba(2,6,23,0.12); }
  .card-icon { margin-bottom:14px; }
  .icon-square { width:40px; height:40px; background:#00a6e3; border-radius:8px; }
  .card-title { font-size:18px; color:#2c2364; margin:8px 0 12px; font-weight:700; }
  .card-excerpt { color:#383838; margin-bottom:18px; line-height:1.5; }
  .btn-sm { padding:8px 14px; border-radius:10px; background:#d92d8a; color:#fff; text-decoration:none; font-weight:600; transition: background .18s ease, transform .18s ease; }
  .btn-sm:hover { transform: translateY(-4px); background:#c02577; }

  /* discover section */
  .discover-section .panel h2 { margin:0 0 12px; font-size:32px; color:#fff; }
  .discover-section .panel p { color: rgba(255,255,255,0.92); }

  /* small screens */
  @media (max-width: 720px){
    .hero-title { font-size: 28px; }
    .hero-sub { font-size:16px; }
    .device-card { padding:12px; }
    .container1 { width:94%; }
  }

  /* ===== Floating animations ===== */
  @keyframes floatY { 0%{transform:translateY(0);}50%{transform:translateY(-18px);}100%{transform:translateY(0);} }
  @keyframes floatYAlt { 0%{transform:translateY(0);}50%{transform:translateY(14px);}100%{transform:translateY(0);} }
  @keyframes scrollY { 0%{transform:translateY(0);opacity:1;}50%{transform:translateY(10px);opacity:0.6;}100%{transform:translateY(0);opacity:1;} }

  /* utilities */
  .text-center { text-align:center; }
  .lead { max-width:900px; margin:0 auto; color:#4b5563; font-size:18px; }
  .btn .icon { width:16px; height:16px; display:inline-block; vertical-align:middle; }
  a:focus, button:focus, input:focus, textarea:focus { outline: 3px solid rgba(0,166,227,0.15); outline-offset: 2px; }

</style>
<?php get_template_part('template-parts/header');?>
  <!-- HERO SECTION -->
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
    <div class="relative z-20 container1 mx-auto px-4 min-h-screen flex items-center">
      <div class="grid lg:grid-cols-2 gap-12 items-center w-full">

        <!-- Left Content -->
        <div 
          class="text-white space-y-8"
          data-aos="fade-right"
          data-aos-duration="800"
        >
          <h1 class="text-5xl lg:text-6xl font-bold leading-tight">
            <span class="block">La solution tout en un</span>
            <span class="block">pour votre établissement</span>
            <span class="block">scolaire</span>
   <!-- Newsletter moved into footer -->
          <p class="text-xl leading-relaxed text-white/90 max-w-xl">
            Découvrez notre écosystème complet de modules intégrés conçus pour répondre à tous les besoins
            de gestion de votre établissement scolaire.
          </p>

          <!-- CTAs removed as requested -->
        </div>

        <!-- Right Content -->
        <div 
          class="relative"
          data-aos="fade-left"
          data-aos-duration="800"
        >
          <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl relative">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/f8af1918abdc2aaa2077d43153cc24f9a532155d.png'); ?>" alt="All in one Modules" class="w-full h-auto rounded-2xl image-zoom-hover" />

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

  <!-- USER MANAGEMENT -->
  <section class="section">
    <div class="container1">
      <div class="two-col reverse-on-mobile section-row">
        <div class="panel panel-gradient">
          <h3 class="text-3xl font-bold mb-6">Portail de gestion des utilisateurs</h3>
          <p class="text-lg leading-relaxed text-white/90 mb-8">Un système complet de gestion des utilisateurs qui permet aux administrateurs de gérer efficacement tous les utilisateurs au sein de l'écosystème éducatif. Contrôlez les autorisations d'accès, surveillez les activités des utilisateurs et assurez une authentification sécurisée sur toutes les plateformes grâce à notre portail avancé de gestion des utilisateurs.</p>
          <a href="#" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
            En savoir plus
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </a>
        </div>
        <div class="panel media-panel">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/20a5287a57a8ec7bd9c7ca93e5282e7bb7bc19c1.png" alt="User Management" />
            <!-- Floating elements -->
              <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/10 rounded-full backdrop-blur-sm" data-loop-float="true"></div>
              <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/10 rounded-full backdrop-blur-sm" data-loop-float="true"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- MODULE CARDS -->
  <section class="section white-section">
    <div class="container1">
      <div class="cards-grid">
        <?php
          $modules = [
            ['title'=>'Panneau d\'administration','description'=>'Contrôle administratif complet avec analyses avancées, gestion des utilisateurs et outils de configuration système pour des opérations scolaires fluides.'],
            ['title'=>'Portail élèves','description'=>'Interface dédiée aux étudiants pour accéder aux cours, devoirs, notes et ressources pédagogiques avec une navigation intuitive.'],
            ['title'=>'Portail parents','description'=>'Plateforme d\'engagement des parents offrant un accès en temps réel aux progrès des étudiants, à l\'assiduité et aux communications scolaires.'],
            ['title'=>'Portail enseignants','description'=>'Outils d\'enseignement complets incluant carnet de notes, planification de cours, suivi de présence et fonctionnalités de communication avec les étudiants.'],
          ];
          foreach ($modules as $m):
        ?>
          <article class="card" data-aos="fade-up" data-aos-duration="600" data-aos-delay="<?php echo esc_attr($counter * 100); ?>">
            <div class="card-icon">
              <div class="icon-square">
              </div>
            </div>
            <h4 class="card-title"><?php echo esc_html($m['title']); ?></h4>
            <p class="card-excerpt"><?php echo esc_html($m['description']); ?></p>
            <a href="#" class="btn btn-primary d-inline-flex align-items-center gap-2 px-5 py-2">
              Découvrir
            </a>
          </article>
          <?php $counter++; ?>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- DISCOVER -->
  <section class="section discover-section" style="background: linear-gradient(135deg, #00a6e3 0%, #25245f 100%);">
    <div class="container1">
      <div class="two-col section-row">
        <div class="relative" data-aos="fade-right" data-aos-duration="800">
          <div class="bg-white/10 backdrop-blur-md rounded-3xl p-8 border border-white/20 shadow-2xl relative">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/83e771d76a95645f203f2dc1d56a4222934b8d0a.png'); ?>" alt="All in one Modules" class="w-full h-auto rounded-2xl image-zoom-hover" />

            <!-- Floating elements -->
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
            <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
          </div>
        </div>
        <div data-aos="fade-left" data-aos-duration="800">
          <h2 class="text-4xl lg:text-5xl font-bold mb-6 text-white">
            Découvrez SKWEELA
          </h2>
          <p class="text-xl opacity-90 leading-relaxed mb-8 text-white">
            Découvrez l'avenir de la gestion éducative
            avec notre plateforme complète conçue pour
            rationaliser tous les aspects de
            l'administration scolaire et de
            l'apprentissage.
          </p>
          <a href="#" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
            Découvrir maintenant
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- MAIN ADMIN -->
  <section class="section">
    <div class="container1" data-aos="fade-up" data-aos-duration="800">
      <div class="two-col reverse-on-mobile section-row">
        <div class="panel media-panel">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/8a5d67ac0f400cdcfb91b877cae3c32e0c918418.png" alt="Admin dashboard" />
            <!-- Floating elements -->
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
            <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
          </div>
        </div>
        <div class="panel panel-gradient">
          <h3 class="text-3xl font-bold mb-6">Admin principal</h3>
          <p class="text-lg leading-relaxed text-white/90 mb-8">Le centre administratif central qui fournit une supervision et un contrôle complets de votre institution éducative. Accédez à des analyses puissantes, gérez tous les comptes utilisateurs, configurez les paramètres système et surveillez l'activité en temps réel sur tous les modules.</p>
          <a href="#" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
            Accéder au tableau de bord
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>

  <!-- STUDENT PORTAL -->
<section class="section">
  <div class="container1 py-5">
    <div class="text-center mb-5">
      <h1 class="text-dark mb-4" style="font-size: 2.5rem; font-weight: bold;">
        Portail élève
      </h1>
      <p class="text-secondary mx-auto fs-5" style="max-width: 800px; line-height: 1.8;">
        Un environnement d'apprentissage dédié spécialement conçu pour les étudiants afin
        d'accéder à leur parcours éducatif. Les étudiants peuvent consulter leurs cours,
        soumettre des devoirs, vérifier leurs notes, communiquer avec les enseignants et
        accéder aux matériels d'apprentissage via une interface intuitive et conviviale.
        Le portail favorise l'apprentissage autonome tout en gardant les étudiants
        connectés à leurs progrès académiques et à la communauté scolaire.
      </p>
    </div>
  </div>
</section>




  <!-- PARENT PORTAL -->
  <section class="section">
    <div class="container1" data-aos="fade-up" data-aos-duration="800">
      <div class="two-col section-row">
        <div class="panel panel-gradient">
          <h3 class="text-3xl font-bold mb-6">Portail parents</h3>
          <p class="text-lg leading-relaxed text-white/90 mb-8">Gardez les parents engagés et informés avec
                    un accès en temps réel aux progrès
                    académiques de leur enfant, aux dossiers de
                    présence et aux communications scolaires. Le
                    portail parents renforce la connexion
                    maison-école en fournissant des aperçus
                    transparents des performances des étudiants,
                    des événements à venir et des annonces
                    importantes. Les parents peuvent facilement
                    suivre le parcours éducatif de leur enfant
                    et rester activement impliqués dans leur
                    réussite académique.</p>
          <a href="#" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
           Accès parents
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </a>
        </div>
        <div class="panel media-panel">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/d6c05ed5a3d79828e3c62d547de4c6029bc00d08.png" alt="Parent portal" />
            <!-- Floating elements -->
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
            <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
          </div>
        </div>
      </div>
    </div>
  </section>

  <!-- TEACHER PORTAL -->
  <section class="section">
    <div class="container1" data-aos="fade-up" data-aos-duration="800">
      <div class="two-col reverse-on-mobile section-row">
        <div class="panel media-panel">
          <div class="media-card">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/736773755b8769dbdc38c4da6f721c0303fdf7d8.png" alt="Teacher portal" />
            <!-- Floating elements -->
            <div class="absolute -top-6 -right-6 w-24 h-24 bg-[#d92d8a]/20 rounded-full backdrop-blur-sm animate-float-slow"></div>
            <div class="absolute -bottom-6 -left-6 w-16 h-16 bg-[#00a6e3]/20 rounded-full backdrop-blur-sm animate-float-slower"></div>
          </div>
        </div>
        <div class="panel panel-gradient">
          <h3 class="text-3xl font-bold mb-6">Portail enseignant</h3>
          <p class="text-lg leading-relaxed text-white/90 mb-8">Donnez aux éducateurs des outils
                    d'enseignement complets conçus pour
                    améliorer la gestion de classe et
                    l'engagement des étudiants. Les enseignants
                    peuvent gérer efficacement leurs classes,
                    créer et noter des devoirs, suivre les
                    progrès des étudiants, communiquer avec les
                    parents et accéder aux ressources
                    éducatives. L'interface intuitive
                    rationalise les tâches administratives,
                    permettant aux enseignants de se concentrer
                    davantage sur ce qu'ils font de mieux -
                    enseigner et inspirer les étudiants.</p>
          <a href="#" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-8 py-3 rounded-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl inline-flex items-center gap-2">
           Accès enseignant
            <svg
              class="w-4 h-4"
              fill="none"
              stroke="currentColor"
              viewBox="0 0 24 24"
            >
              <path
                stroke-linecap="round"
                stroke-linejoin="round"
                stroke-width="2"
                d="M13 7l5 5m0 0l-5 5m5-5H6"
              />
            </svg>
          </a>
        </div>
      </div>
    </div>
  </section>
<!-- Newsletter & Footer -->
  <?php get_template_part('template-parts/footer') ?>

