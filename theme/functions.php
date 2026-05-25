<?php

define('TEST', 1);

/* SCIENTIC PLATFORM (1page) + RESEARCH PAGES */
$CCUL_RESEARCH_IDS	= [

    //About
    68,

    //Research
    958, 133, 221, 223, 225, 258, 260, 262, 383, 435, 489, 494, 1301, 1330, 2057, 5821, 6513, 6998, 7469, 7430, 7572, 7602, 7729, 7797

];

$CCUL_JS			= [
	"CCUL",
    "layout/Modal",
    "module/Home",
	"module/MemberModal"
];


function my_theme_enqueue_styles() {

	global $CCUL_JS;
https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css

	//fancybox
	wp_enqueue_style( 'fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.css' );
	wp_enqueue_script( 'fancybox', 'https://cdn.jsdelivr.net/npm/@fancyapps/ui@6.0/dist/fancybox/fancybox.umd.js' );

	//p.js
    wp_enqueue_script( 'p', get_stylesheet_directory_uri() . '/js/p.js', array('jquery'), '1.0.0', true );

    //bootstrap
    wp_enqueue_script( 'bootstrap', get_stylesheet_directory_uri() . '/bootstrap-4.1.3-dist/js/bootstrap.min.js', array('jquery') );

    wp_enqueue_style( 'bootstrap', get_stylesheet_directory_uri() . '/bootstrap-4.1.3-dist/css/bootstrap.min.css' );

    //parent style
    wp_enqueue_style( 'parent-style', get_template_directory_uri() . '/style.css' );


    wp_enqueue_style( 'ccul-divi', get_stylesheet_directory_uri() . '/includes/css/divi.css');

    /*wp_enqueue_style( 'bootstrap-css', get_stylesheet_directory_uri() . '/bootstrap-4.1.3-dist/css/bootstrap-theme.min.css' );*/

    if ( TEST ) {

		$deps = ['fancybox', 'jquery', 'p'];

    	foreach( $CCUL_JS as $k => $src ) {

    		wp_enqueue_script( 'child' . $k . '-js', get_stylesheet_directory_uri() . '/js/core/' . $src . ".js", $deps, time() );

    	}

    } else {

    	 wp_enqueue_script( 'child-js', get_stylesheet_directory_uri() . '/js/ccul.min.js', array('jquery', 'p'), '1.0.0', true );

    }

}


//use $ sign in jQuery
function my_js_variables(){

	global $CCUL_RESEARCH_IDS;

?>
  
  <script type="text/javascript">var /*$ = jQuery.noConflict(),*/ CCUL_RESEARCH_IDS = [<?php echo implode(',', $CCUL_RESEARCH_IDS); ?>], CCUL_THEME_PATH = '<?php echo get_stylesheet_directory_uri(); ?>/';</script>

<?php

}

add_action ( 'wp_head', 			'my_js_variables' );

add_action( 'wp_enqueue_scripts',	'my_theme_enqueue_styles' );
