<?php get_header(); while ( have_posts() ) : the_post(); ?>
<section><div class="wrap entry" style="max-width:760px"><h1><?php the_title(); ?></h1><p class="sub"><?php echo esc_html( get_the_date() ); ?></p><?php the_content(); ?>
<hr><p><strong>Found this helpful?</strong> Ask Himani a question on WhatsApp.</p><a class="btn wa" href="<?php echo esc_url( ts_wa( 'Hi Himani, I read your article "' . get_the_title() . '" and have a question.' ) ); ?>">Message on WhatsApp</a></div></section>
<?php endwhile; get_footer();
