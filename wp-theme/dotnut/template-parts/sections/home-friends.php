<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="friends" id="friends" aria-labelledby="friendsTitle">
	<div class="container">
		<div class="friends-grid">
			<div class="friend-intro reveal">
				<h2 class="friends-title" id="friendsTitle"><?php echo esc_html( $s['title'] ); ?><span><?php echo esc_html( $s['title_2'] ); ?></span></h2>
				<p class="friends-lead"><?php echo esc_html( $s['lead'] ); ?></p>
				<?php if ( $s['link'] ) : ?>
				<a href="<?php echo esc_url( dn_link( $s['link_url'] ) ); ?>" class="link-arrow"><?php echo esc_html( $s['link'] ); ?> <?php echo dn_icon( 'arrow' ); // phpcs:ignore ?></a>
				<?php endif; ?>
			</div>
			<?php foreach ( $s['friends'] as $f ) : ?>
			<div class="friend">
				<div class="friend-photo"><?php echo dn_img( $f['image'], $f['name'] . ' ' . __( 'character', 'dotnut' ) ); // phpcs:ignore ?></div>
				<h3 class="friend-name"><?php echo esc_html( $f['name'] ); ?></h3>
				<p class="friend-tag"><?php echo esc_html( $f['tag'] ); ?></p>
			</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
