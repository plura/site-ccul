<?php

define('TEST', 1);

$CCUL_RESEARCH_IDS  = array(133, 221, 223, 225, 258, 260, 262, 383, 435, 489, 494);

$CCUL_JS            = array(
    "CCUL",
    "module/ResearchModule"
);


function my_theme_enqueue_styles() {

    global $CCUL_JS;

    //p.js
    wp_enqueue_script( 'p', get_stylesheet_directory_uri() . '/js/p.js', array('jquery'), '1.0.0', true );

    //bootstrap
    wp_enqueue_script( 'bootstrap-js', get_stylesheet_directory_uri() . '/bootstrap-3.3.6-dist/js/bootstrap.min.js', array('jquery') );

    wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/bootstrap-3.3.6-dist/css/bootstrap.min.css' );

    wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/bootstrap-3.3.6-dist/css/bootstrap-theme.min.css' );    

    //parent style
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );


    if ( TEST ) {

        foreach( $CCUL_JS as $k => $src ) {

            wp_enqueue_script( 'child' . $k . '-js', get_stylesheet_directory_uri() . '/js/core/' . $src . ".js", array('jquery'), '1.0.0', true );

        }

    } else {

         wp_enqueue_script( 'child-js', get_stylesheet_directory_uri() . '/js/ccul.min.js', array('jquery'), '1.0.0', true );

    }

}


//use $ sign in jQuery
function my_js_variables(){

    global $CCUL_RESEARCH_IDS;

?>
  
  <script type="text/javascript">var $ = jQuery.noConflict(), CCUL_RESEARCH_IDS = [<?php echo implode(',', $CCUL_RESEARCH_IDS); ?>], CCUL_THEME_PATH = '<?php echo get_stylesheet_directory_uri(); ?>/';</script>

<?php

}


add_action ( 'wp_head',             'my_js_variables' );

add_action( 'wp_enqueue_scripts',   'my_theme_enqueue_styles' );


?>