<?php
/**
 * Block Template: Credibility
 *
 * @param array      $block The block settings and attributes.
 * @param string     $content The block inner HTML (empty).
 * @param bool       $is_preview True during backend preview render.
 * @param int|string $post_id The post ID the block is rendering content against.
 */

$hide_top_curve = get_field('hide_top_curve', $block['id']);
$hide_curve_class = !empty( $hide_top_curve ) ? 'hide-curve': '';

// Figure indexes (A.01, A.02 …) are on unless explicitly switched off.
// Blocks saved before these fields existed return null, which counts as "on".
$show_figure_index = get_field('show_figure_index', $block['id']);
$hide_index_class  = ( false === $show_figure_index || '0' === $show_figure_index ) ? 'credibility--no-index' : '';

// Stats per row on desktop (4 by default; 3 for the six-card layout)
$stats_columns = get_field('stats_columns', $block['id']);
$columns_class = ( '3' === (string) $stats_columns ) ? 'credibility--cols-3' : '';

// Logos label switches the logos to a compact accreditation strip
$logos_label = get_field('logos_label', $block['id']);
$logos_link  = get_field('logos_link', $block['id']);

$attrs = get_block_wrapper_attributes([
'class' => trim( 'credibility position-relative w-100 ' . $hide_curve_class . ' ' . $hide_index_class . ' ' . $columns_class ),
]);

$allowed_blocks = ['core/heading', 'core/paragraph', 'core/group'];

$template = [
  // Section label (e.g. "Credibility") – a paragraph, so the page's real
  // headings stay in order
  ['core/paragraph', [
    'placeholder' => 'Label, e.g. Credibility',
    'className' => 'credibility__title ani-top ani-fade',
  ]],
  ['core/heading', [
    'level' => 2,
    'placeholder' => 'Heading…',
    'className' => 'credibility__heading ani-top ani-fade',
  ]],
  ['core/group', [
    'className' => 'credibility__columns ani-top ani-fade',
  ], [
    ['core/paragraph', [
      'className' => 'credibility__text',
    ]],
    ['core/paragraph', [
      'className' => 'credibility__text',
    ]],
  ]],
];
?>

<section <?= $attrs; ?>>
  <div class="container">
    <div class="credibility__wrapper position-relative z-1 mx-auto">

      <InnerBlocks
        allowedBlocks="<?php echo esc_attr( wp_json_encode( $allowed_blocks ) ); ?>"
        template="<?php echo esc_attr( wp_json_encode( $template ) ); ?>"
      />

      <?php if ( have_rows('stats') ): ?>
        <div class="credibility__stats">
          <?php while ( have_rows('stats') ): the_row(); 
            $value = get_sub_field('value') ? get_sub_field('value') : '';
            $numeric_value = preg_replace('/[^0-9.]/', '', $value);
            $unit = preg_replace('/[0-9.\s]/', '', $value);
            $preffix = get_sub_field('preffix') ? get_sub_field('preffix') : '';
            $suffix = get_sub_field('suffix') ? get_sub_field('suffix') : '';
            // Inch/foot marks read as a unit, not an accent: thin and navy
            $suffix_class = in_array( trim( $suffix ), ['″', '"', '′', "'"], true ) ? ' credibility__suffix--unit' : '';
            $label  = get_sub_field('label')  ? get_sub_field('label')  : '';
            $show_index = get_sub_field('show_index');
            $stat_class = ( false === $show_index || '0' === $show_index ) ? ' credibility__stat--no-index' : '';
            ?>
            <div class="credibility__stat<?php echo esc_attr( $stat_class ); ?>">
              <div class="credibility__value">
                <?php if (!empty( $preffix )): ?>
                  <span class="credibility__prefix"><?php echo esc_html( $preffix ); ?></span>
                <?php endif; ?>
                  <span class="credibility__number" data-target="<?php echo esc_attr( $numeric_value ); ?>" data-unit="<?php echo esc_attr( $unit ); ?>"><?php echo esc_html($value); ?></span>
                <?php if ( $suffix ): ?>
                  <span class="credibility__suffix<?php echo esc_attr( $suffix_class ); ?>"><?php echo esc_html( $suffix ); ?></span>
                <?php endif; ?>
              </div>
              <p class="credibility__label mb-0"><?php echo esc_html( $label ); ?></p>
            </div>
          <?php endwhile; ?>
        </div>
      <?php endif; ?>
    </div>

    <?php if ( have_rows('logos') && ! empty( $logos_label ) ): ?>
      <div class="credibility__accreditations ani-top ani-fade">
        <div class="credibility__accreditations-label">
          <span><?php echo wp_kses( $logos_label, ['br' => []] ); ?></span>
          <?php if ( ! empty( $logos_link['url'] ) ): ?>
            <a href="<?php echo esc_url( $logos_link['url'] ); ?>"<?php echo ! empty( $logos_link['target'] ) ? ' target="' . esc_attr( $logos_link['target'] ) . '" rel="noopener"' : ''; ?>><?php echo esc_html( $logos_link['title'] ?: __( 'View all', 'sms' ) ); ?> &rarr;</a>
          <?php endif; ?>
        </div>
        <div class="credibility__accreditations-logos">
          <?php while ( have_rows('logos') ): the_row();
            $image  = get_sub_field('image');
            $alt    = get_sub_field('alt') ?: ( $image['alt'] ?? '' );
            $height = (int) get_sub_field('height');
            ?>
            <?php if ( $image ): ?>
              <img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>" loading="lazy"<?php echo $height ? ' style="height:' . $height . 'px"' : ''; ?>>
            <?php endif; ?>
          <?php endwhile; ?>
        </div>
      </div>
    <?php elseif ( have_rows('logos') ): ?>
      <div class="credibility__logos">
        <?php while ( have_rows('logos') ): the_row(); 
          $image = get_sub_field('image');
          $alt   = get_sub_field('alt') ?: $image['alt'];
          ?>
          <?php if ( $image ): ?>
            <div class="credibility__logo ani-top ani-fade"><img src="<?php echo esc_url( $image['url'] ); ?>" alt="<?php echo esc_attr( $alt ); ?>"></div>
          <?php endif; ?>
        <?php endwhile; ?>
      </div>
    <?php endif; ?>
  </div>
</section>
