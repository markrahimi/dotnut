<?php
defined( 'ABSPATH' ) || exit;
$s    = $args['s'];
$last = count( $s['chapters'] ) - 1;
?>
<section class="story" id="story" aria-labelledby="storyTitle">
	<div class="story-pin" id="storyPin">
		<div class="container story-head">
			<div>
				<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
				<h2 class="story-title" id="storyTitle"><?php echo esc_html( $s['title'] ); ?></h2>
				<p class="story-swipe" aria-hidden="true"><?php esc_html_e( 'Swipe', 'dotnut' ); ?> <svg viewBox="0 0 26 12"><path d="M1 6h23M19 1l5 5-5 5"/></svg></p>
			</div>
		</div>
		<div class="story-viewport" id="storyViewport">
			<ol class="story-track" id="storyTrack">
				<?php foreach ( $s['chapters'] as $i => $ch ) : ?>
				<li class="chapter<?php echo $i === $last ? ' chapter--final' : ''; ?>">
					<figure class="chapter-art"><?php echo dn_img( $ch['image'], $ch['alt'] ); // phpcs:ignore ?></figure>
					<div class="chapter-copy">
						<span class="chapter-num"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $ch['title'] ); ?></h3>
						<p><?php echo dn_kses( $ch['text'] ); // phpcs:ignore ?></p>
					</div>
				</li>
				<?php endforeach; ?>
			</ol>
		</div>
		<div class="container">
			<div class="story-progress" aria-hidden="true">
				<span class="sp-label"><?php echo esc_html( $s['from'] ); ?></span>
				<span class="sp-line"><span class="sp-fill" id="storyFill"></span><span class="sp-dot" id="storyDot"></span></span>
				<span class="sp-label"><?php echo esc_html( $s['to'] ); ?> <?php echo dn_icon( 'heart-sm' ); // phpcs:ignore ?></span>
			</div>
		</div>
	</div>
</section>
