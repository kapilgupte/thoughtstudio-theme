<?php get_header(); ?>
<section><div class="wrap" style="max-width:820px">
<?php if ( is_home() ) : ?><div class="eyebrow">Blog</div><h1>Notes for parents</h1><p class="sub">Practical, science-backed ideas on behaviour, emotions and connection.</p><?php endif; ?>
<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
<article class="post"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p class="sub"><?php echo esc_html( get_the_date() ); ?></p><p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_content() ) ), 32 ) ); ?></p><a class="more" href="<?php the_permalink(); ?>">Read more</a></article>
<?php endwhile; the_posts_pagination(); else : ?><h1>Page not found</h1><p>Try the <a href="<?php echo esc_url( home_url( '/' ) ); ?>">home page</a> or message us on WhatsApp.</p><?php endif; ?></div></section>
<?php get_footer();
