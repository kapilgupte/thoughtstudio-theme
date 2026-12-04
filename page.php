<?php get_header(); while ( have_posts() ) : the_post(); ?>
<section><div class="wrap entry" style="max-width:760px"><h1><?php the_title(); ?></h1><?php the_content(); ?></div></section>
<?php endwhile; get_footer();
