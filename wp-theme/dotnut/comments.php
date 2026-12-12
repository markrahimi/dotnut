<?php
/**
 * Comments.
 *
 * @package DotNut
 */

defined( 'ABSPATH' ) || exit;
if ( post_password_required() ) {
	return;
}
?>
<div id="comments" class="dn-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="dash-h"><?php echo esc_html( sprintf( /* translators: %d count */ _n( '%d comment', '%d comments', get_comments_number(), 'dotnut' ), get_comments_number() ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 40 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form( array( 'class_submit' => 'btn btn--primary' ) ); ?>
</div>
