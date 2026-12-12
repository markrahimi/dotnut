<?php
/**
 * Blog index, archives and search.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( is_search() ) {
	$dn_eyebrow = __( 'Search', 'dotnut' );
	/* translators: %s query */
	$dn_title = sprintf( __( 'Results for “%s”', 'dotnut' ), get_search_query() );
} elseif ( is_archive() ) {
	$dn_eyebrow = __( 'Archive', 'dotnut' );
	$dn_title   = wp_strip_all_tags( get_the_archive_title() );
} else {
	$dn_eyebrow = __( 'Journal', 'dotnut' );
	$dn_title   = get_option( 'page_for_posts' ) ? get_the_title( get_option( 'page_for_posts' ) ) : __( 'Blog', 'dotnut' );
}
?>
<section class="container sp-head"><div><p class="eyebrow"><?php echo esc_html( $dn_eyebrow ); ?></p><h1 class="sp-title"><?php echo esc_html( $dn_title ); ?></h1></div></section>
<section class="container">
	<?php if ( have_posts() ) : ?>
	<div class="dn-posts">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
		<article <?php post_class( 'dn-post-card' ); ?>>
			<a class="dn-post-media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
				<?php
				if ( has_post_thumbnail() ) {
					the_post_thumbnail( 'dn-card', array( 'alt' => '' ) );
				} else {
					echo dn_img( 'images/story/01-kerman.webp' ); // phpcs:ignore
				}
				?>
			</a>
			<div class="dn-post-body">
				<p class="pcard-cat"><?php echo esc_html( get_the_date() ); ?></p>
				<h2 class="dn-post-title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<p><?php echo esc_html( wp_strip_all_tags( get_the_excerpt() ) ); ?></p>
				<a class="link-arrow" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read more', 'dotnut' ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
			</div>
		</article>
		<?php endwhile; ?>
	</div>
	<div class="dn-pager"><?php the_posts_pagination( array( 'mid_size' => 1, 'prev_text' => '←', 'next_text' => '→' ) ); ?></div>
	<?php else : ?>
	<div class="sp-empty">
		<?php echo dn_img( 'images/friends/cta-almond.webp' ); // phpcs:ignore ?>
		<h2 class="grunge-title"><?php esc_html_e( 'Nothing', 'dotnut' ); ?><br><span><?php esc_html_e( 'here yet.', 'dotnut' ); ?></span></h2>
		<?php get_search_form(); ?>
	</div>
	<?php endif; ?>
</section>
<?php
get_footer();
