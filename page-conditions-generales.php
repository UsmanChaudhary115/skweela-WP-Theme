<?php
/* Template Name: Terms Page (Styled) */
/* Place this file in your theme folder (e.g. wp-content/themes/your-theme/page-terms.php) */
//get_header();
?>

<style>
/* ---------- Layout & Utilities (aim to match your React styles) ---------- */

:root{
  --accent-a:#00a6e3;
  --accent-b:#25245f;
  --accent-c:#d92d8a;
  --glass-border: rgba(255,255,255,0.5);
  --card-bg: rgba(255,255,255,0.92); /* near white for cards */
  --card-border: rgba(255,255,255,0.5);
  --shadow-strong: 0 30px 60px rgba(2,6,23,0.18);
  --shadow-soft: 0 12px 30px rgba(2,6,23,0.06);
  --max-content: 896px; /* tailwind max-w-4xl */
}

/* Reset small things to ensure consistent look */
.page-terms * { box-sizing: border-box; }

/* ---------- HERO ---------- */
.terms-hero {
  position: relative;
  min-height: 60vh;
  display: flex;
  align-items: center;
  justify-content: center;
  overflow: hidden;
  color: #fff;
  background: linear-gradient(135deg, var(--accent-a) 0%, var(--accent-b) 50%, var(--accent-c) 100%);
}

/* Big blurred glass blobs */
.terms-hero .blob {
  position: absolute;
  border-radius: 999px;
  filter: blur(48px);
  opacity: 0.85;
  pointer-events: none;
}
.blob.blob-1 { width: 288px; height: 288px; top: 6rem; left: 3rem; background: rgba(255,255,255,0.08); animation: floatSlow 6s ease-in-out infinite; }
.blob.blob-2 { width: 384px; height: 384px; bottom: 3rem; right: 3rem; background: rgba(217,45,138,0.18); animation: floatSlower 7s ease-in-out infinite; }
.blob.blob-3 { width: 600px; height: 600px; top: 50%; left: 50%; transform: translate(-50%,-50%); background: rgba(0,166,227,0.08); animation: pulse 8s ease-in-out infinite; }

/* small floating dots */
.float-dot { position: absolute; border-radius:50%; backdrop-filter: blur(4px); }
.float-dot.dot-a { width:16px; height:16px; top:8rem; left:6rem; background: rgba(255,255,255,0.25); animation: floatYsmall 4s ease-in-out infinite;}
.float-dot.dot-b { width:24px; height:24px; top:9rem; right:12rem; background: rgba(217,45,138,0.22); animation: floatYsmall 5s ease-in-out infinite;}
.float-dot.dot-c { width:32px; height:32px; bottom:8rem; left:10rem; background: rgba(0,166,227,0.16); animation: floatYsmall 6s ease-in-out infinite; }

/* hero content wrapper */
.terms-hero .hero-inner{
  position: relative;
  z-index: 3;
  width: 100%;
  padding: 48px 18px;
  text-align: center;
}
.terms-hero h1 {
  font-size: 3.25rem; /* 5xl-ish */
  line-height: 1.03;
  font-weight: 800;
  margin: 0 0 18px;
}
.terms-hero p.lead {
  font-size: 1.125rem;
  max-width: 720px;
  margin: 0 auto;
  color: rgba(255,255,255,0.95);
  line-height: 1.6;
}

/* ---------- CONTENT PANELS ---------- */
.content-section {
  padding: 72px 16px;
  background: linear-gradient(180deg,#f8fafc,#e2e8f0);
}
.content-wrapper { max-width: var(--max-content); margin: 0 auto; }

/* Card style that mirrors your React rounded + blur + border + shadow */
.terms-card {
  background: rgba(255,255,255,0.80);
  backdrop-filter: blur(8px);
  border-radius: 16px;
  padding: 32px;
  margin-bottom: 20px;
  box-shadow: var(--shadow-strong);
  border: 1px solid rgba(255,255,255,0.5);
}

/* Titles and text */
.terms-card h2 {
  font-size: 1.5rem;
  color: #010433;
  margin: 0 0 18px;
  font-weight: 700;
}
.terms-card p {
  color: #374151; /* gray-700 */
  line-height: 1.6;
  margin: 0 0 12px;
}
.terms-card ul { margin: 0 0 0 1.25rem; color: #374151; line-height: 1.6; }

/* little responsive tweaks */
@media (max-width: 900px){
  .terms-hero h1 { font-size: 2rem; }
  .terms-hero p.lead { font-size: 1rem; padding: 0 8px; }
  .terms-card { padding: 22px; margin-bottom: 16px; }
}

/* ---------- BUTTON STYLE (hero CTA imitation) ---------- */
.btn-terms-primary {
  display: inline-flex;
  align-items: center;
  gap: 10px;
  background: var(--accent-c);
  color: #fff;
  padding: 12px 22px;
  border-radius: 10px;
  text-decoration: none;
  font-weight: 600;
  box-shadow: 0 10px 30px rgba(217,45,138,0.16);
  transition: transform .22s ease, box-shadow .22s ease, background .18s ease;
  border: none;
}
.btn-terms-primary:hover { transform: translateY(-4px); box-shadow: 0 18px 40px rgba(0,0,0,0.18); background:#c02577; }

/* ---------- FLOAT / ANIMATIONS ---------- */
@keyframes floatSlow { 0%{transform:translateY(0);}50%{transform:translateY(-18px);}100%{transform:translateY(0);} }
@keyframes floatSlower { 0%{transform:translateY(0);}50%{transform:translateY(14px);}100%{transform:translateY(0);} }
@keyframes pulse { 0%{transform:scale(1);}50%{transform:scale(1.03);}100%{transform:scale(1);} }
@keyframes floatYsmall { 0%{transform:translateY(0);}50%{transform:translateY(10px);}100%{transform:translateY(0);} }

/* reveal-on-scroll (imitates motion/react) */
.reveal {
  opacity: 0;
  transform: translateY(30px);
  transition: transform 0.8s cubic-bezier(.2,.9,.3,1), opacity 0.8s ease;
  will-change: transform, opacity;
}
.reveal.visible {
  opacity: 1;
  transform: translateY(0);
}

/* subtle card hover */
.terms-card:hover { box-shadow: 0 36px 80px rgba(2,6,23,0.14); transform: translateY(-6px); transition: transform .22s ease, box-shadow .22s ease; }

/* small helper */
.center { text-align:center; }
</style>
<?php get_template_part('template-parts/header');?>
<main class="page-terms">

  <!-- HERO -->
  <header class="terms-hero" role="banner" aria-label="Terms hero">
    <div class="blob blob-1" aria-hidden="true"></div>
    <div class="blob blob-2" aria-hidden="true"></div>
    <div class="blob blob-3" aria-hidden="true"></div>

    <div class="float-dot dot-a" aria-hidden="true"></div>
    <div class="float-dot dot-b" aria-hidden="true"></div>
    <div class="float-dot dot-c" aria-hidden="true"></div>

    <div class="hero-inner">
      <div class="container">
        <div class="center">
          <h1 class="reveal" data-delay="0.2">Conditions générales</h1>
          <p class="lead reveal" data-delay="0.4">
            Les présentes conditions générales régissent l'utilisation de notre plateforme Skweela et définissent les droits et obligations de chaque partie.
          </p>
        </div>
      </div>
    </div>
  </header>

  <!-- CONTENT -->
  <section class="content-section" aria-labelledby="terms-content">
    <div class="content-wrapper">

      <!-- We'll output the same sections and content as your React page -->
      <?php
      $sections = [
        [
          'title' => 'Conditions générales pour Skweela',
          'content' => [
            "Bienvenue sur Skweela, une plateforme de gestion scolaire de données Skool. Ces conditions générales constituent notre offre légale et réglementent l'utilisation de la plateforme.",
            "L'utilisation de ce site implique l'acceptation complète de ces termes. Veuillez lire attentivement."
          ],
        ],
        [
          'title' => '1. Définitions',
          'content' => [
            '"Skweela" désigne la plateforme de gestion scolaire et ses services associés.',
            '"Utilisateur" désigne toute personne utilisant Skweela.',
            '"Contenu Utilisateur" désigne les données, textes, images et autres documents publiés sur Skweela.'
          ],
        ],
        [
          'title' => '2. Comptes et responsabilités des utilisateurs',
          'content' => [
            "Les utilisateurs doivent fournir des informations précises lors de l'inscription.",
            "Les utilisateurs sont responsables de la confidentialité et de la sécurité de leurs comptes.",
            "Les utilisateurs sont juridiquement responsables de leurs activités."
          ],
        ],
        [
          'title' => '3. Politique d\'utilisation acceptable',
          'content' => [
            "Aucun contenu illégal, frauduleux ou abusif n'est autorisé.",
            "Les utilisateurs ne doivent pas transmettre de virus ou contenu dangereux.",
            "Tout contenu inapproprié sera supprimé sans préavis."
          ],
        ],
        [
          'title' => '4. Administration de l\'école et données sur les élèves',
          'content' => [
            "Les écoles sont responsables des données des élèves et de la conformité à la réglementation.",
            "Les parents et élèves peuvent accéder à leurs informations via l'administration scolaire."
          ],
        ],
        [
          'title' => '5. Frais et modalités de paiement',
          'content' => [
            "Certaines fonctionnalités de Skweela peuvent être payantes.",
            "Les frais sont affichés dans les paramètres du compte.",
            "Les paiements sont gérés par des services tiers sécurisés."
          ],
        ],
        [
          'title' => '6. Limitation de la responsabilité',
          'content' => [
            "Skweela n'est pas responsable des pertes de données causées par des facteurs externes au-delà d'un contrôle raisonnable.",
            "Notre responsabilité se limite au remboursement éventuel des frais de service."
          ],
        ],
        [
          'title' => '7. Clôture des comptes',
          'content' => [
            "Les utilisateurs peuvent supprimer leurs comptes à tout moment.",
            "Les comptes violant nos politiques peuvent être désactivés sans préavis."
          ],
        ],
        [
          'title' => '8. Droits de propriété intellectuelle',
          'content' => [
            "Tout le contenu de Skweela est la propriété de Skweela ou de ses partenaires.",
            "Les utilisateurs conservent leurs droits sur les données et fichiers qu'ils publient."
          ],
        ],
        [
          'title' => '9. Confidentialité et protection des données',
          'content' => [
            "Notre politique de confidentialité détaille comment vos données sont utilisées.",
            "L'utilisation de Skweela implique l'acceptation de ces politiques."
          ],
        ],
        [
          'title' => '10. Changements aux conditions',
          'content' => [
            "Skweela peut réviser ces conditions à tout moment.",
            "Continuer à utiliser la plateforme signifie que vous acceptez les nouvelles conditions."
          ],
        ],
        [
          'title' => '11. Droit applicable et règlement des différends',
          'content' => [
            "Ces conditions sont régies par les lois du Maroc.",
            "Tout litige sera réglé selon la juridiction applicable.",
            "Contact : info@skweela.com | Téléphone : +212 771-242810 | Adresse : 82 Bd Abdelmoumen, Casablanca 20360, Maroc"
          ],
        ]
      ];

      $idx = 0;
      foreach ($sections as $sec):
        $idx++;
      ?>
        <article class="terms-card reveal" data-delay="<?php echo esc_attr(0.05 * $idx + 0.1); ?>">
          <h2><?php echo esc_html($sec['title']); ?></h2>
          <?php foreach ($sec['content'] as $para): ?>
            <?php if (strpos($para, "\n") !== false): ?>
              <p><?php echo nl2br(esc_html($para)); ?></p>
            <?php else: ?>
              <p><?php echo esc_html($para); ?></p>
            <?php endif; ?>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>

    </div>
  </section>

  <?php
  /* If you have a newsletter template part, include it similarly:
     get_template_part('template-parts/newsletter'); */
  ?>

</main>

<script>
/* Minimal JS to reproduce the "whileInView" motion effect (IntersectionObserver).
   It reads data-delay and staggers reveals. No dependency required.
*/
(function(){
  if (!('IntersectionObserver' in window)) {
    // fallback: reveal all
    document.querySelectorAll('.reveal').forEach(function(el){ el.classList.add('visible'); });
    return;
  }

  const revealEls = document.querySelectorAll('.reveal');
  const io = new IntersectionObserver((entries, observer) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const el = entry.target;
        const delay = parseFloat(el.getAttribute('data-delay') || '0');
        el.style.transitionDelay = (delay) + 's';
        el.classList.add('visible');
        observer.unobserve(el);
      }
    });
  }, { threshold: 0.12 });

  revealEls.forEach(el => io.observe(el));
})();
</script>

<?php get_template_part('template-parts/footer') ?>
