<?php
/* Template Name: Thank You */
//get_header();
?>
<?php get_template_part('template-parts/header');?>
<section class="min-h-screen flex flex-col justify-center items-center bg-white text-center px-6">
  <svg xmlns="http://www.w3.org/2000/svg" class="h-20 w-20 mx-auto mb-6 text-green-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
  </svg>
  <h1 class="text-4xl font-bold mb-3 text-gray-800">Merci pour votre message !</h1>
  <p class="text-lg text-gray-600 mb-8 max-w-xl">
    Nous avons bien reçu votre demande et vous répondrons dans les plus brefs délais. 
  </p>
  <a href="<?php echo home_url(); ?>" class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-6 py-2 rounded-md transition-all duration-300 hover:scale-105 hover:shadow-lg">
    Retour à l’accueil
  </a>
</section>

<?php get_template_part('template-parts/footer') ?>
