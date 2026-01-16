<?php
/*
Plugin Name: Track Post Type
Description: Registers a custom post type for tracks.
Version: 1.0
Author: Gustavo Martínez
*/

function register_track_post_type() {
    register_post_type('track', [
        /* Nombre en el menu del panel para administradores */
        'labels' => [
            'name' => 'Canciones',
            'singular_name' => 'Canción',
            'add_new_item' => 'Añadir nueva canción',
        ],

        /* Disponible en front end */
        'public' => true,
        
        /* Icono en el menu */
        'menu_icon' => 'dashicons-album',
        
        /* Supports, funciones disponibles desde wordpress 
            options: "editor" text editor from wordpress
        */ 
        
        'supports' => ['title', 'thumbnail'],
        
        /* Mostrar en el editor de bloques de wordpress */
        'show_in_rest' => false,
    ]);
}

add_action('init', 'register_track_post_type');

function add_track_meta_boxes() {
    add_meta_box(
        'track_details', 
        /* Label */
        'Información sobre la canción', 
        'render_track_meta_box', 
        'track', 
        'normal', 
        'high'
    );
}
add_action('add_meta_boxes', 'add_track_meta_boxes');

function render_track_meta_box($post) {
    $artist = get_post_meta($post->ID, 'track_artist', true);
    $year = get_post_meta($post->ID, 'track_year', true);
    $youtube_link = get_post_meta($post->ID, 'track_youtube', true);
    $spotify_link = get_post_meta($post->ID, 'track_spotify', true);
    
    // Use nonce for security
    wp_nonce_field('save_track_details', 'track_nonce');
    ?>
    <p>
        <label for="track_artist">Arista</label>
        <input type="text" id="track_artist" name="track_artist" value="<?php echo esc_attr($artist); ?>" />
    </p>
    <p>
        <label for="track_year">Año</label>
        <input type="number" id="track_year" name="track_year" value="<?php echo esc_attr($year); ?>" min="1900" max="<?php echo date('Y'); ?>" />
    </p>
    <p>
        <label for="track_youtube">YouTube Link</label>
        <input type="url" id="track_youtube" name="track_youtube" value="<?php echo esc_attr($youtube_link); ?>" />
    </p>
    <p>
        <label for="track_spotify">Spotify Link</label>
        <input type="url" id="track_spotify" name="track_spotify" value="<?php echo esc_attr($spotify_link); ?>" />
    </p>
    <?php
}

function save_track_details($post_id) {
    // Verify nonce
    if (!isset($_POST['track_nonce']) || !wp_verify_nonce($_POST['track_nonce'], 'save_track_details')) {
        return;
    }

    // Prevent autosave
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    // Check user permissions
    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    // Save custom fields
    if (isset($_POST['track_artist'])) {
        update_post_meta($post_id, 'track_artist', sanitize_text_field($_POST['track_artist']));
    }
    if (isset($_POST['track_year'])) {
        update_post_meta($post_id, 'track_year', sanitize_text_field($_POST['track_year']));
    }
    if (isset($_POST['track_youtube'])) {
        update_post_meta($post_id, 'track_youtube', esc_url($_POST['track_youtube']));
    }
    if (isset($_POST['track_spotify'])) {
        update_post_meta($post_id, 'track_spotify', esc_url($_POST['track_spotify']));
    }
}
add_action('save_post', 'save_track_details');


// Enqueue custom admin CSS
function custom_admin_styles() {
    $screen = get_current_screen();
    if ($screen->post_type == 'track') {
        wp_enqueue_style('track-admin-style', plugin_dir_url(__FILE__) . 'track-post-type.css');
    }
}
add_action('admin_enqueue_scripts', 'custom_admin_styles');