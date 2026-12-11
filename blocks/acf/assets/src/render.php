<?php
/**
 * Block Template: Assets
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during backend preview render.
 * @param   int $post_id The post ID the block is rendering content against.
 */

$cards  = get_field('cards');
$button = get_field('button');
$attrs  = get_block_wrapper_attributes(['class' => 'assets position-relative']);

$allowed_blocks = ['core/paragraph', 'core/heading'];
$template = [
	['core/paragraph', [
		'placeholder' => 'Label, e.g. Our assets',
		'className'   => 'assets__label ani-top ani-fade',
	]],
	['core/heading', [
		'level'       => 2,
		'placeholder' => 'Heading…',
		'className'   => 'assets__heading ani-top ani-fade',
	]],
	['core/paragraph', [
		'placeholder' => 'Intro…',
		'className'   => 'assets__intro ani-top ani-fade',
	]],
];
?>

<section <?= $attrs; ?>>
	<div class="container">
		<div class="assets__head">
			<InnerBlocks
				allowedBlocks="<?php echo esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
				template="<?php echo esc_attr( wp_json_encode( $template ) ); ?>"
			/>
		</div>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="assets__grid">
				<?php foreach ( $cards as $card ) :
					$link  = ! empty( $card['link']['url'] ) ? $card['link'] : null;
					$tag   = $link ? 'a' : 'div';
					$href  = $link ? ' href="' . esc_url( $link['url'] ) . '"' : '';
					$href .= ( $link && ! empty( $link['target'] ) ) ? ' target="' . esc_attr( $link['target'] ) . '" rel="noopener"' : '';
					?>
					<<?php echo $tag . $href; ?> class="assets__card ani-top ani-fade">
						<div class="assets__media">
							<?php
							if ( ! empty( $card['image'] ) ) {
								echo wp_get_attachment_image( $card['image'], 'large', false, ['class' => 'assets__image', 'loading' => 'lazy'] );
							}
							?>
						</div>
						<div class="assets__body">
							<?php if ( ! empty( $card['title'] ) ) : ?>
								<h3 class="assets__title"><?php echo esc_html( $card['title'] ); ?></h3>
							<?php endif; ?>
							<?php if ( ! empty( $card['text'] ) ) : ?>
								<p class="assets__text"><?php echo esc_html( $card['text'] ); ?></p>
							<?php endif; ?>
							<?php if ( ! empty( $card['meta'] ) ) : ?>
								<span class="assets__meta"><?php echo esc_html( $card['meta'] ); ?></span>
							<?php endif; ?>
						</div>
					</<?php echo $tag; ?>>
				<?php endforeach; ?>
			</div>
		<?php elseif ( $is_preview ) : ?>
			<p class="assets__empty"><?php esc_html_e( 'Add asset cards in the block settings.', 'sms' ); ?></p>
		<?php endif; ?>

		<?php if ( ! empty( $button['url'] ) ) : ?>
			<div class="assets__cta ani-top ani-fade">
				<a class="assets__button" href="<?php echo esc_url( $button['url'] ); ?>"<?php echo ! empty( $button['target'] ) ? ' target="' . esc_attr( $button['target'] ) . '" rel="noopener"' : ''; ?>><?php echo esc_html( $button['title'] ?: __( 'View all', 'sms' ) ); ?></a>
			</div>
		<?php endif; ?>
	</div>
</section>
