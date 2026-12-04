<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="hdr"><div class="wrap">
<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">ThoughtStudio <span style="font-weight:400">by Himani</span></a>
<nav class="nav">
<a href="<?php echo esc_url( home_url( '/#programmes' ) ); ?>">Programmes</a>
<a href="<?php echo esc_url( home_url( '/#group-sessions' ) ); ?>">Group sessions</a>
<a href="<?php echo esc_url( home_url( '/about-us/' ) ); ?>">About</a>
<a href="<?php echo esc_url( home_url( '/blog-standard/' ) ); ?>">Blog</a>
<a href="<?php echo esc_url( home_url( '/contact-us/' ) ); ?>">Contact</a>
<a class="btn wa" href="<?php echo esc_url( ts_wa( 'Hi Himani, I found you through the website and would like to know more.' ) ); ?>">Message on WhatsApp</a>
</nav></div></header>
