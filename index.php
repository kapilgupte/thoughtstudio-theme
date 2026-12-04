<?php get_header(); ?>
<section><div class="wrap" style="max-width:820px"><?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article class="post"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><?php the_excerpt(); ?></article>
<?php endwhile; else : ?><h1>Page not found</h1><p>Try the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">home page</a> or message us on WhatsApp.</p><?php endif; ?></div></section>
<?php get_footer();
