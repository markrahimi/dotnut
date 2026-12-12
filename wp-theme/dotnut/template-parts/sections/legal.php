<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container sp-head sp-head--legal">
	<div>
		<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
		<h1 class="sp-title"><?php echo esc_html( $s['title'] ); ?><span><?php echo esc_html( $s['title_2'] ); ?></span></h1>
		<?php if ( $s['notice'] ) : ?><p class="lg-draft"><?php echo esc_html( $s['notice'] ); ?></p><?php endif; ?>
	</div>
</section>
<section class="container lg">
	<nav class="lg-toc" aria-label="<?php esc_attr_e( 'On this page', 'dotnut' ); ?>">
		<?php foreach ( $s['items'] as $it ) : ?>
		<a href="#<?php echo esc_attr( $it['id'] ); ?>"><?php echo esc_html( $it['title'] ); ?></a>
		<?php endforeach; ?>
		<?php if ( $s['toc_link'] ) : ?>
		<a href="<?php echo esc_url( dn_link( $s['toc_url'] ) ); ?>"><?php echo esc_html( $s['toc_link'] ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
		<?php endif; ?>
	</nav>
	<div class="lg-body">
		<?php foreach ( $s['items'] as $it ) : ?>
		<article id="<?php echo esc_attr( $it['id'] ); ?>" class="lg-sec">
			<h2><?php echo esc_html( $it['title'] ); ?></h2>
			<?php echo dn_richtext( dn_link( $it['body'] ) ); // phpcs:ignore ?>
		</article>
		<?php endforeach; ?>
	</div>
</section>
