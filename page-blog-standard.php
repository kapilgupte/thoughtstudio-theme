<?php get_header(); $q = new WP_Query( array( 'post_type' => 'post', 'posts_per_page' => 12, 'paged' => max( 1, get_query_var( 'paged' ) ) ) ); ?>
<section><div class="wrap" style="max-width:820px"><div class="eyebrow">Blog</div><h1>Notes for parents</h1>
<?php while ( $q->have_posts() ) : $q->the_post(); ?>
<article class="post"><h2 style="font-size:1.4rem"><a href="<?php the_permalink(); ?>" style="text-decoration:none"><?php the_title(); ?></a></h2><p class="sub"><?php echo esc_html( get_the_date() ); ?></p><p><?php echo esc_html( wp_trim_words( get_the_excerpt(), 38 ) ); ?></p></article>
<?php endwhile; wp_reset_postdata(); ?>
</div></section>
<?php get_footer();
