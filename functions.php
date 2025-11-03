<?php
// Theme functions: enqueue styles and scripts, register menus

function skweela_enqueue_assets() {
    // Enqueue main stylesheet (expects assets/css/index.css to exist)
    wp_enqueue_style('skweela-main', get_template_directory_uri() . '/assets/css/index.css', array(), filemtime(get_template_directory() . '/assets/css/index.css'));
    // Enqueue small animations helper stylesheet (appended helpers)
    $anim_path = get_template_directory() . '/assets/css/animations.css';
    if ( file_exists( $anim_path ) ) {
        wp_enqueue_style('skweela-animations', get_template_directory_uri() . '/assets/css/animations.css', array('skweela-main'), filemtime($anim_path));
    }
    // AOS (Animate On Scroll) for motion effects
    wp_enqueue_style('aos-css', 'https://unpkg.com/aos@2.3.4/dist/aos.css');
    wp_enqueue_script('aos-js', 'https://unpkg.com/aos@2.3.4/dist/aos.js', array(), null, true);
    wp_add_inline_script('aos-js', 'AOS.init();');

    // Enqueue theme JS driver
    $js_path = get_template_directory() . '/assets/js/main.js';
    if ( file_exists( $js_path ) ) {
        wp_enqueue_script('skweela-main-js', get_template_directory_uri() . '/assets/js/main.js', array(), filemtime($js_path), true);
    }
}
add_action('wp_enqueue_scripts', 'skweela_enqueue_assets');

function skweela_theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_post_type_support('post', 'excerpt');
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'skweela-wp-theme'),
    ));
}
add_action('after_setup_theme', 'skweela_theme_setup');



// handling custom database table for contact form submissions
add_action('admin_post_nopriv_handle_contact_form', 'handle_contact_form');
add_action('admin_post_handle_contact_form', 'handle_contact_form');

function handle_contact_form() {
    $prenom = sanitize_text_field($_POST['prenom']);
    $nom = sanitize_text_field($_POST['nom']);
    $email = sanitize_email($_POST['email']);
    $etablissement = sanitize_text_field($_POST['etablissement']);
    $message = sanitize_textarea_field($_POST['message']);

    // Save to database
    global $wpdb;
    $wpdb->insert(
        "{$wpdb->prefix}contact_form_submissions",
        [
            'prenom' => $prenom,
            'nom' => $nom,
            'email' => $email,
            'etablissement' => $etablissement,
            'message' => $message,
            'created_at' => current_time('mysql')
        ]
    );

    // Redirect to thank-you page
    wp_redirect(home_url('/thank-you'));
    exit;
}


// Add a custom admin page to view contact form submissions
add_action('admin_menu', 'register_contact_submissions_page');

function register_contact_submissions_page() {
    add_menu_page(
        'Contact Submissions',          // Page title
        'Contact Submissions',          // Menu title
        'manage_options',               // Capability (only admins)
        'contact-submissions',          // Slug
        'render_contact_submissions_page', // Callback
        'dashicons-email-alt2',         // Icon
        26                              // Position
    );
}

function render_contact_submissions_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'contact_form_submissions';

    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY id DESC");
    echo '<div class="wrap">';
    echo '<h1>Contact Form Submissions</h1>';

    if (empty($results)) {
        echo '<p>No submissions yet.</p>';
    } else {
        echo '<table class="widefat fixed striped">';
        echo '<thead><tr>
            <th>ID</th>
            <th>Prénom</th>
            <th>Nom</th>
            <th>Email</th>
            <th>Établissement</th>
            <th>Message</th>
            <th>Date</th>
        </tr></thead><tbody>';

        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->prenom) . '</td>';
            echo '<td>' . esc_html($row->nom) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->etablissement) . '</td>';
            echo '<td>' . nl2br(esc_html($row->message)) . '</td>';
            echo '<td>' . esc_html($row->created_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    }

    echo '</div>';
}



// === Handle Demo Form Submission ===
add_action('admin_post_nopriv_handle_demo_form', 'handle_demo_form');
add_action('admin_post_handle_demo_form', 'handle_demo_form');

function handle_demo_form() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'demo_requests';

    // Sanitize fields
    $data = [
        'nomEtablissement' => sanitize_text_field($_POST['nomEtablissement']),
        'adresse' => sanitize_text_field($_POST['adresse']),
        'telephone' => sanitize_text_field($_POST['telephone']),
        'ville' => sanitize_text_field($_POST['ville']),
        'personneContact' => sanitize_text_field($_POST['personneContact']),
        'email' => sanitize_email($_POST['email']),
        'nombreEleves' => sanitize_text_field($_POST['nombreEleves']),
        'message' => sanitize_textarea_field($_POST['message']),
        'submitted_at' => current_time('mysql')
    ];

    // Insert into DB
    $wpdb->insert($table_name, $data);

    // Redirect to thank-you page
    wp_redirect(home_url('/thank-you'));
    exit;
}

// === Admin Page for Demo Form Responses ===
function register_demo_requests_menu_page() {
    add_menu_page(
        'Demo Requests',               // Page title
        'Demo Requests',               // Menu title
        'manage_options',              // Capability
        'demo-requests',               // Menu slug
        'display_demo_requests_page',  // Callback
        'dashicons-feedback',          // Icon
        26                             // Position
    );
}
add_action('admin_menu', 'register_demo_requests_menu_page');

function display_demo_requests_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'demo_requests';
    $results = $wpdb->get_results("SELECT * FROM $table_name ORDER BY submitted_at DESC");

    echo '<div class="wrap">';
    echo '<h1 class="wp-heading-inline">Demo Form Responses</h1>';
    echo '<hr class="wp-header-end">';
    
    if (!empty($results)) {
        echo '<table class="widefat fixed striped">';
        echo '<thead><tr>
            <th>ID</th>
            <th>Nom établissement</th>
            <th>Adresse</th>
            <th>Téléphone</th>
            <th>Ville</th>
            <th>Personne Contact</th>
            <th>Email</th>
            <th>Nombre Élèves</th>
            <th>Message</th>
            <th>Date</th>
        </tr></thead><tbody>';
        
        foreach ($results as $row) {
            echo '<tr>';
            echo '<td>' . esc_html($row->id) . '</td>';
            echo '<td>' . esc_html($row->nomEtablissement) . '</td>';
            echo '<td>' . esc_html($row->adresse) . '</td>';
            echo '<td>' . esc_html($row->telephone) . '</td>';
            echo '<td>' . esc_html($row->ville) . '</td>';
            echo '<td>' . esc_html($row->personneContact) . '</td>';
            echo '<td>' . esc_html($row->email) . '</td>';
            echo '<td>' . esc_html($row->nombreEleves) . '</td>';
            echo '<td>' . esc_html($row->message) . '</td>';
            echo '<td>' . esc_html($row->submitted_at) . '</td>';
            echo '</tr>';
        }

        echo '</tbody></table>';
    } else {
        echo '<p>No demo requests found yet.</p>';
    }

    echo '</div>';
}


function my_theme_create_default_pages() {
    $pages = [
        'Blog',
        'Conditions Generales',
        'Contact',
        'Demo',
        'Fonctionnalites',
        'Modules',
        'Politique de Confidentialite',
        'Privacy Policy',
        'Sample Page',
        'Thank You'
    ];

    foreach ($pages as $page_title) {
        if (!get_page_by_title($page_title)) {
            wp_insert_post([
                'post_title'   => $page_title,
                'post_type'    => 'page',
                'post_status'  => 'publish',
            ]);
        }
    }


}
add_action('after_switch_theme', 'my_theme_create_default_pages');


function my_theme_create_tables() {
    global $wpdb;

    $charset_collate = $wpdb->get_charset_collate();

    // Contact Form Submissions Table
    $contact_table = $wpdb->prefix . 'contact_form_submissions';
    $contact_sql = "CREATE TABLE $contact_table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        prenom varchar(100) NOT NULL,
        nom varchar(100),
        email varchar(100) NOT NULL,
        etablissement varchar(150),
        message text NOT NULL,
        created_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    // Demo Requests Table
    $demo_table = $wpdb->prefix . 'demo_requests';
    $demo_sql = "CREATE TABLE $demo_table (
        id mediumint(9) NOT NULL AUTO_INCREMENT,
        nomEtablissement varchar(255) NOT NULL,
        adresse varchar(255) NOT NULL,
        telephone varchar(50) NOT NULL,
        ville varchar(100) NOT NULL,
        personneContact varchar(150) NOT NULL,
        email varchar(100) NOT NULL,
        nombreEleves varchar(50),
        message text,
        submitted_at datetime DEFAULT CURRENT_TIMESTAMP NOT NULL,
        PRIMARY KEY (id)
    ) $charset_collate;";

    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
    dbDelta($contact_sql);
    dbDelta($demo_sql);
}

// Hook into theme activation
add_action('after_switch_theme', 'my_theme_create_tables');

?>
