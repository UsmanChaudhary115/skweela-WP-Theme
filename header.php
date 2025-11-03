<!-- <?php
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>

<header class="bg-gradient-to-r from-[#4169E1]/20 via-[#2952A3]/25 to-[#4169E1]/20 backdrop-blur-xl border-b border-[#4169E1]/30 sticky top-0 z-50 transition-all duration-300 shadow-lg shadow-[#4169E1]/15">
  <div class="container mx-auto px-4">
    <div class="flex items-center justify-between h-20">
      <div class="flex-shrink-0">
        <a href="<?php echo esc_url(home_url('/')); ?>">
          <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/3f724d227b16c0cee490d763e72173d3e9b8c4dc.png'); ?>" alt="Skweela Logo" class="h-16 w-auto" />
        </a>
      </div>

      <nav class="hidden md:flex items-center space-x-8">
        <?php
          if (has_nav_menu('primary')) {
            wp_nav_menu(array('theme_location' => 'primary', 'container' => false, 'menu_class' => '', 'items_wrap' => '%3$s'));
          } else {
        ?>
          <a href="<?php echo esc_url(home_url('/')); ?>" class="hover:text-[#00a6e3] transition-colors duration-200 uppercase tracking-wide">Accueil</a>
          <a href="<?php echo esc_url(home_url('/fonctionnalites')); ?>" class="hover:text-[#00a6e3] transition-colors duration-200 uppercase tracking-wide">Fonctionnalités</a>
          <a href="<?php echo esc_url(home_url('/modules')); ?>" class="hover:text-[#00a6e3] transition-colors duration-200 uppercase tracking-wide">Modules</a>
          <a href="<?php echo esc_url(home_url('/blog')); ?>" class="hover:text-[#00a6e3] transition-colors duration-200 uppercase tracking-wide">Blog</a>
          <a href="<?php echo esc_url(home_url('/contact')); ?>" class="hover:text-[#00a6e3] transition-colors duration-200 uppercase tracking-wide">Contact</a>
        <?php } ?>
      </nav>

      <a href="<?php echo esc_url(home_url('/demo')); ?>" class="inline-block">
        <button class="bg-[#d92d8a] hover:bg-[#c02577] text-white px-6 py-2 rounded-md transition-all duration-300 hover:scale-105 hover:shadow-lg">Demo</button>
      </a>
    </div>
  </div>
</header>

<main id="site-content"> -->
