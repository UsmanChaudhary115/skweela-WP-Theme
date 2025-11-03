<?php
/* Template Name: Privacy Policy */
//get_header();
?>

<style>
/* Root colors and shadows */
:root{
  --accent-a:#00a6e3;
  --accent-b:#25245f;
  --accent-c:#d92d8a;
  --shadow-strong: 0 30px 60px rgba(2,6,23,0.18);
  --shadow-soft: 0 12px 30px rgba(2,6,23,0.06);
}

/* Animations */
@keyframes floatSlow {0%,100%{transform:translateY(0);}50%{transform:translateY(-18px);} }
@keyframes floatSlower {0%,100%{transform:translateY(0);}50%{transform:translateY(14px);} }
@keyframes pulse {0%,100%{transform:scale(1);}50%{transform:scale(1.03);} }
@keyframes floatYsmall {0%,100%{transform:translateY(0);}50%{transform:translateY(10px);} }

/* Reveal on scroll */
.reveal{opacity:0;transform:translateY(30px);transition:transform .8s cubic-bezier(.2,.9,.3,1),opacity .8s ease;}
.reveal.visible{opacity:1;transform:translateY(0);}

/* Hero */
.privacy-hero{
  position:relative;
  min-height:60vh;
  display:flex;
  align-items:center;
  justify-content:center;
  text-align:center;
  color:#fff;
  overflow:hidden;
  background:linear-gradient(135deg,var(--accent-a),var(--accent-b) 50%,var(--accent-c));
}
.blob{position:absolute;border-radius:999px;filter:blur(48px);opacity:.85;}
.blob-1{width:288px;height:288px;top:6rem;left:3rem;background:rgba(255,255,255,0.08);animation:floatSlow 6s ease-in-out infinite;}
.blob-2{width:384px;height:384px;bottom:3rem;right:3rem;background:rgba(217,45,138,0.18);animation:floatSlower 7s ease-in-out infinite;}
.blob-3{width:600px;height:600px;top:50%;left:50%;transform:translate(-50%,-50%);background:rgba(0,166,227,0.08);animation:pulse 8s ease-in-out infinite;}

.float-dot{position:absolute;border-radius:50%;backdrop-filter:blur(4px);}
.dot-a{width:16px;height:16px;top:8rem;left:6rem;background:rgba(255,255,255,.25);animation:floatYsmall 4s ease-in-out infinite;}
.dot-b{width:24px;height:24px;top:9rem;right:12rem;background:rgba(217,45,138,.22);animation:floatYsmall 5s ease-in-out infinite;}
.dot-c{width:32px;height:32px;bottom:8rem;left:10rem;background:rgba(0,166,227,.16);animation:floatYsmall 6s ease-in-out infinite;}

.privacy-hero .inner{position:relative;z-index:3;padding:48px 18px;}
.privacy-hero h1{font-size:3.25rem;font-weight:800;line-height:1.03;margin:0 0 18px;}
.privacy-hero p{font-size:1.125rem;max-width:720px;margin:0 auto;color:rgba(255,255,255,.95);line-height:1.6;}

/* Content Section */
.privacy-content{padding:72px 16px;background:linear-gradient(180deg,#f8fafc,#e2e8f0);}
.privacy-wrapper{max-width:896px;margin:0 auto;}

.privacy-card{
  background:rgba(255,255,255,.8);
  backdrop-filter:blur(8px);
  border-radius:16px;
  padding:32px;
  margin-bottom:20px;
  box-shadow:var(--shadow-strong);
  border:1px solid rgba(255,255,255,.5);
  transition:transform .22s ease,box-shadow .22s ease;
}
.privacy-card:hover{transform:translateY(-6px);box-shadow:0 36px 80px rgba(2,6,23,0.14);}
.privacy-card h2{font-size:1.5rem;color:#010433;margin-bottom:18px;font-weight:700;}
.privacy-card p,.privacy-card ul{color:#374151;line-height:1.6;margin-bottom:12px;}
.privacy-card ul{margin-left:1.25rem;}
</style>
<?php get_template_part('template-parts/header');?>
<main class="page-privacy">

  <!-- HERO -->
  <section class="privacy-hero">
    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>
    <div class="float-dot dot-a"></div>
    <div class="float-dot dot-b"></div>
    <div class="float-dot dot-c"></div>

    <div class="inner">
      <h1 class="reveal" data-delay="0.2">Politique de confidentialité pour Skweela</h1>
      <p class="reveal" data-delay="0.4">
        Votre confidentialité est importante pour nous. Découvrez comment nous collectons, utilisons et protégeons vos informations personnelles.
      </p>
    </div>
  </section>

  <!-- CONTENT -->
  <section class="privacy-content">
    <div class="privacy-wrapper">

      <?php
      $sections = [
        [
          'title'=>'Introduction',
          'content'=>[
            "Chez Skweela, nous nous efforçons de protéger vos renseignements personnels en conformité avec la réglementation.",
            "Cette politique de confidentialité vous informe de nos pratiques concernant la collecte, l'utilisation et la divulgation de renseignements personnels.",
            "En utilisant notre site Web ou nos services, vous acceptez les pratiques décrites dans cette politique."
          ]
        ],
        [
          'title'=>'1. Renseignements que nous recueillons',
          'content'=>[
            "Nous recueillons différents types d'informations pour améliorer nos Services.",
            "Lorsque vous utilisez nos Services, nous pouvons recueillir et traiter les données suivantes :",
            "• Nom, prénom, adresse e-mail",
            "• Numéro de téléphone",
            "• Adresse physique, informations techniques et données d’utilisation"
          ]
        ],
        [
          'title'=>'2. Comment nous utilisons vos renseignements',
          'content'=>[
            "Nous utilisons les informations collectées pour fournir, maintenir et améliorer nos services, traiter les transactions, gérer votre compte et communiquer avec vous."
          ]
        ],
        [
          'title'=>'3. Comment nous partageons vos renseignements',
          'content'=>[
            "Nous ne vendons ni ne louons vos renseignements personnels. Cependant, nous pouvons partager vos données avec des tiers dans certaines circonstances limitées."
          ]
        ],
        [
          'title'=>'4. Sécurité des données',
          'content'=>[
            "Nous mettons en œuvre des mesures techniques et administratives pour assurer la sécurité de vos données et prévenir tout accès non autorisé."
          ]
        ],
        [
          'title'=>'5. Droits et contrôle de l\'utilisateur',
          'content'=>[
            "Vous avez le droit d’accéder, de modifier ou de supprimer vos informations personnelles. Contactez-nous pour exercer ces droits."
          ]
        ],
        [
          'title'=>'6. Politique de conservation des données',
          'content'=>[
            "Nous conservons vos données aussi longtemps que nécessaire pour fournir nos services et respecter nos obligations légales."
          ]
        ],
        [
          'title'=>'7. Services et intégrations de tiers',
          'content'=>[
            "Notre plateforme peut intégrer ou lier à des services tiers disposant de leurs propres politiques de confidentialité."
          ]
        ],
        [
          'title'=>'8. Vie privée des enfants',
          'content'=>[
            "Nos services ne sont pas destinés aux enfants de moins de 13 ans. Nous ne collectons pas sciemment leurs informations personnelles."
          ]
        ],
        [
          'title'=>'9. Cookies et technologies de suivi',
          'content'=>[
            "Nous utilisons des cookies et autres technologies similaires pour améliorer nos performances et personnaliser votre expérience."
          ]
        ],
        [
          'title'=>'10. Changements à cette politique',
          'content'=>[
            "Nous pouvons modifier cette politique de confidentialité à tout moment conformément à la législation applicable."
          ]
        ],
        [
          'title'=>'11. Coordonnées',
          'content'=>[
            "Courriel : support@skweela.com",
            "Téléphone : +212 774 43830",
            "Site web : skweela.com"
          ]
        ],
        [
          'title'=>'12. Loi applicable et compétence',
          'content'=>[
            "La présente politique est régie par les lois du Maroc.",
            "Tout litige sera résolu conformément à la juridiction compétente."
          ]
        ],
      ];

      $i = 0;
      foreach($sections as $sec):
        $i++;
      ?>
        <article class="privacy-card reveal" data-delay="<?php echo 0.05*$i + 0.1; ?>">
          <h2><?php echo esc_html($sec['title']); ?></h2>
          <?php foreach($sec['content'] as $p): ?>
            <p><?php echo esc_html($p); ?></p>
          <?php endforeach; ?>
        </article>
      <?php endforeach; ?>

    </div>
  </section>
</main>

<script>
(function(){
  if(!('IntersectionObserver' in window)){
    document.querySelectorAll('.reveal').forEach(el=>el.classList.add('visible'));
    return;
  }
  const io=new IntersectionObserver((entries,obs)=>{
    entries.forEach(entry=>{
      if(entry.isIntersecting){
        const el=entry.target;
        const d=parseFloat(el.dataset.delay||'0');
        el.style.transitionDelay=d+'s';
        el.classList.add('visible');
        obs.unobserve(el);
      }
    });
  },{threshold:0.12});
  document.querySelectorAll('.reveal').forEach(el=>io.observe(el));
})();
</script>

  <?php get_template_part('template-parts/footer') ?>
