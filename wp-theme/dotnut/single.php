<?php
/**
 * Single post.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	if ( function_exists( 'dn_is_built_with_elementor' ) && dn_is_built_with_elementor() ) {
		the_content();
		continue;
	}
	?>
<section class="container sp-head"><div><p class="eyebrow"><?php echo esc_html( get_the_date() ); ?></p><h1 class="sp-title"><?php the_title(); ?></h1></div></section>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'container dn-prose' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?><figure class="dn-post-hero"><?php the_post_thumbnail( 'dn-wide' ); ?></figure><?php endif; ?>
	<?php the_content(); ?>
	<?php wp_link_pages(); ?>
	<nav class="dn-post-nav"><?php previous_post_link( '%link', '← %title' ); ?><?php next_post_link( '%link', '%title →' ); ?></nav>
	<?php
	if ( comments_open() || get_comments_number() ) {
		comments_template();
	}
	?>
</article>
	<?php
endwhile;
get_footer();
