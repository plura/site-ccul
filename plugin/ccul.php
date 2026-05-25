<?php

/*
 * Plugin Name: CCUL
 * Description: Site specific code changes for site ccul.pt
 * Domain Path: /languages
 * Text Domain: campersonway
 */

$MODULES = [
	'p/p'
];


foreach ($MODULES as $module) {

	$path = dirname( __FILE__ ) . "/" . $module . ".php";

	if( file_exists( $path ) ) {

		include_once( $path );

	}

}