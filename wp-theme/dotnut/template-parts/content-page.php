<?php
/**
 * Regular page content.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="container sp-head"><div><h1 class="sp-title"><?php the_title(); ?></h1></div></section>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'container dn-prose' ); ?>>
	<?php
	the_content();
	wp_link_pages();
	?>
</article>
<?php
if ( comments_open() || get_comments_number() ) {
	echo '<div class="container dn-prose">';
	comments_template();
	echo '</div>';
}
