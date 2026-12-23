<?php
define('TUT_THEME_DIR_URI', get_template_directory_uri());
define('TUT_THEME_DIR', get_template_directory());
add_post_type_support('page', 'excerpt');   
add_theme_support('post-thumbnails');
add_theme_support('custom-header');
add_theme_support('menus');
add_theme_support('custom-background');
register_sidebar([
    'name'          => 'sidebar Location',
    'id'            => 'sidebar',
    'before_widget' => '<div class="widget bg-white rounded-lg shadow p-4 mb-4">',
    'after_widget'  => '</div>',
    'before_title'  => '<h3 class="text-lg font-bold mb-2 text-gray-900">',
    'after_title'   => '</h3>',
]);
register_nav_menus([
    'primary' => __('Primary Menu', 'tutorial'),
]);
add_theme_support('custom-logo');
add_action('init', function () {
    register_post_type('product', [
        'labels'      => ['name' => 'Products', 'singular_name' => 'Product'],
        'public'      => true,
        'has_archive' => true,
        'supports'    => ['title', 'editor', 'thumbnail', 'excerpt'],
        'rewrite'     => ['slug' => 'products'],
        'menu_icon'   => 'dashicons-cart',
    ]);
});

//Include composer autoloader
require_once TUT_THEME_DIR . '/vendor/autoload.php';
class Tutorial_Theme {
    public static $instance = null;
    private function __construct(){

    include TUT_THEME_DIR . '/includes/categories.php';
add_action('wp_enqueue_scripts',[$this,'enqueue_styles']);
    }

    public function enqueue_styles(){
        wp_enqueue_style('tutorial-theme', TUT_THEME_DIR_URI . '/style.css');
    }
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
}
Tutorial_Theme::get_instance();