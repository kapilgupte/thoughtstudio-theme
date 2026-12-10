<?php
// ThoughtStudio theme. WhatsApp number is only ever used inside links, never printed as text.
const TS_WA_NUMBER = '919511245192';
const TS_EMAIL     = 'himani@thoughtstudio.org.in';
const TS_INSTA     = 'https://www.instagram.com/thoughtstudiobyhimani';

function ts_wa( $msg ) {
	return 'https://wa.me/' . TS_WA_NUMBER . '?text=' . rawurlencode( $msg );
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	wp_enqueue_style( 'thoughtstudio', get_stylesheet_uri(), array(), filemtime( get_stylesheet_directory() . '/style.css' ) );
} );

// Upcoming workshops: Himani adds them under "Workshops" in the WordPress menu.
add_action( 'init', function () {
	register_post_type( 'ts_workshop', array(
		'labels'      => array( 'name' => 'Workshops', 'singular_name' => 'Workshop', 'add_new_item' => 'Add workshop' ),
		'public'      => false,
		'show_ui'     => true,
		'menu_icon'   => 'dashicons-calendar-alt',
		'supports'    => array( 'title', 'editor' ),
	) );
} );
add_action( 'add_meta_boxes', function () {
	add_meta_box( 'ts_ws', 'Workshop date', function ( $p ) {
		wp_nonce_field( 'ts_ws', 'ts_ws_n' );
		printf( '<p><label>Date<br><input type="date" name="ts_date" value="%s"></label></p><p><label>Time and details (e.g. 7 PM IST, online)<br><input type="text" style="width:100%%" name="ts_time" value="%s"></label></p>',
			esc_attr( get_post_meta( $p->ID, 'ts_date', true ) ), esc_attr( get_post_meta( $p->ID, 'ts_time', true ) ) );
	}, 'ts_workshop' );
} );
add_action( 'save_post_ts_workshop', function ( $id ) {
	if ( ! isset( $_POST['ts_ws_n'] ) || ! wp_verify_nonce( $_POST['ts_ws_n'], 'ts_ws' ) || ! current_user_can( 'edit_post', $id ) ) { return; }
	update_post_meta( $id, 'ts_date', sanitize_text_field( $_POST['ts_date'] ?? '' ) );
	update_post_meta( $id, 'ts_time', sanitize_text_field( $_POST['ts_time'] ?? '' ) );
} );

// Create the Instagram page (/start) once if it does not exist.
add_action( 'init', function () {
	if ( get_option( 'ts_setup_v1' ) ) { return; }
	if ( ! get_page_by_path( 'start' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Start here', 'post_name' => 'start', 'post_content' => 'Instagram link page. Content is built into the theme.' ) );
	}
	update_option( 'ts_setup_v1', 1 );
}, 20 );

// Retired pages: send visitors somewhere useful instead of a dead end.
add_action( 'template_redirect', function () {
	$path = strtolower( trim( wp_parse_url( $_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH ), '/' ) );
	$map  = array(
		'our-services'                        => '/#programmes',
		'services/group-coaching'             => '/#group-sessions',
		'services/1-on-1-coaching'            => '/#consultation',
		'services/workshops'                  => '/#workshops',
		'services/multiple-intelligence-test' => '/',
		'consultation'                        => '/#consultation',
		'contacts'                            => '/contact-us/',
		'shop'                                => '/',
	);
	if ( isset( $map[ $path ] ) ) { wp_safe_redirect( home_url( $map[ $path ] ), 301 ); exit; }
}, 1 );

function ts_upcoming_workshops() {
	return get_posts( array( 'post_type' => 'ts_workshop', 'numberposts' => 6, 'meta_key' => 'ts_date', 'orderby' => 'meta_value', 'order' => 'ASC',
		'meta_query' => array( array( 'key' => 'ts_date', 'value' => current_time( 'Y-m-d' ), 'compare' => '>=', 'type' => 'DATE' ) ) ) );
}

/* Homepage title and meta description (override old SEO plugin values) */
function ts_home_title(){ return 'Parenting Guidance, Online Group Sessions & 1:1 Consultation | ThoughtStudio by Himani'; }
function ts_home_desc(){ return 'Online group sessions and one-to-one consultations for parents of children 0-8, teenagers, and parents-to-be. Practical, science-backed parenting support from Himani Gupte, Parent-Child Relationship Consultant.'; }
add_filter( 'pre_get_document_title', function( $t ){ return is_front_page() ? ts_home_title() : $t; }, 99 );
add_filter( 'rank_math/frontend/title', function( $t ){ return is_front_page() ? ts_home_title() : $t; }, 99 );
add_filter( 'rank_math/frontend/description', function( $d ){ return is_front_page() ? ts_home_desc() : $d; }, 99 );
add_action( 'wp_head', function(){
	if ( is_front_page() && ! defined( 'RANK_MATH_VERSION' ) ) {
		echo '<meta name="description" content="' . esc_attr( ts_home_desc() ) . '">' . "\n";
	}
}, 1 );

/* Page descriptions for inner pages */
add_filter( 'rank_math/frontend/description', function( $d ){
	$map = array(
		'about-us'     => 'Meet Himani Gupte, Parent-Child Relationship Consultant, Parenting Educator and Behaviour Therapist. Her approach to understanding children and building emotionally healthy families.',
		'contact-us'   => 'Message Himani on WhatsApp or email to ask about online group sessions, free workshops and one-to-one parenting consultations.',
		'blog-standard'=> 'Practical, science-backed notes for parents on behaviour, emotions, ADHD, screen time and connection, by Himani Gupte.',
	);
	if ( is_page() || is_home() ) { $slug = is_home() ? 'blog-standard' : get_post_field( 'post_name', get_queried_object_id() ); if ( isset( $map[ $slug ] ) ) return $map[ $slug ]; }
	return $d;
}, 98 );
/* Keep redirected and link-only pages out of the sitemap */
add_filter( 'rank_math/sitemap/entry', function( $url ){
	$skip = array( 'multiple-intelligence-test', 'our-services', 'start', 'consultation', 'shop', 'contacts' );
	$loc  = is_array( $url ) && isset( $url['loc'] ) ? trim( wp_parse_url( $url['loc'], PHP_URL_PATH ), '/' ) : '';
	return in_array( $loc, $skip, true ) ? false : $url;
}, 10, 1 );
add_filter( 'rank_math/sitemap/enable_caching', '__return_false' );

/* Basic security headers */
add_action( 'send_headers', function(){
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );

/* Create the Privacy Policy page once (content comes from page-privacy-policy.php) */
add_action( 'init', function(){
	if ( get_option( 'ts_setup_v2' ) ) return;
	if ( ! get_page_by_path( 'privacy-policy' ) ) {
		wp_insert_post( array( 'post_type' => 'page', 'post_status' => 'publish', 'post_title' => 'Privacy Policy', 'post_name' => 'privacy-policy', 'post_content' => ' ' ) );
	}
	update_option( 'ts_setup_v2', 1 );
}, 20 );
