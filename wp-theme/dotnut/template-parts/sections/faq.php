<?php
defined( 'ABSPATH' ) || exit;
$s = $args['s'];
?>
<section class="container ct-faq-wrap" id="<?php echo esc_attr( $s['anchor'] ? $s['anchor'] : 'faq' ); ?>">
	<div class="ct-faq-grid">
		<div class="ct-faq-head reveal">
			<p class="eyebrow"><?php echo esc_html( $s['eyebrow'] ); ?></p>
			<h2 class="grunge-title"><?php echo dn_title2( $s['title'], $s['title_2'], true ); // phpcs:ignore ?></h2>
			<?php if ( $s['sub'] ) : ?>
			<p class="ab-sub"><?php echo esc_html( $s['sub'] ); ?> <?php if ( $s['sub_link'] ) : ?><a href="<?php echo esc_url( dn_link( $s['sub_url'] ) ); ?>"><?php echo esc_html( $s['sub_link'] ); ?></a>.<?php endif; ?></p>
			<?php endif; ?>
		</div>
		<div class="ct-faq" data-stagger>
			<?php foreach ( $s['items'] as $i => $it ) : ?>
			<details<?php echo $i ? '' : ' open'; ?>><summary><?php echo esc_html( $it['q'] ); ?></summary><p><?php echo dn_kses( dn_link( $it['a'] ) ); // phpcs:ignore ?></p></details>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php
// FAQ structured data for search engines.
$dn_faq = array(
	'@context'   => 'https://schema.org',
	'@type'      => 'FAQPage',
	'mainEntity' => array_map(
		fn( $it ) => array(
			'@type'          => 'Question',
			'name'           => $it['q'],
			'acceptedAnswer' => array( '@type' => 'Answer', 'text' => wp_strip_all_tags( $it['a'] ) ),
		),
		$s['items']
	),
);
echo '<script type="application/ld+json">' . wp_json_encode( $dn_faq ) . '</script>';
