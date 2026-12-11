<?php
/**
 * Block Template: Benefits
 *
 * @param array $block The block settings and attributes.
 */

$attrs = get_block_wrapper_attributes([
    'class' => 'benefits position-relative',
]);

$allowed_blocks = ['core/paragraph', 'core/heading', 'core/list', 'core/buttons', 'core/group'];

// Label, heading and intro, then a numbered grid of benefits (B.01, B.02 …)
// and a call-out panel with a button.
$template = [
  ['core/paragraph', [
    'className' => 'benefits__label ani-top ani-fade',
  ]],
  ['core/heading', [
    'level'     => 2,
    'className' => 'benefits__heading ani-top ani-fade',
  ]],
  ['core/paragraph', [
    'placeholder' => 'Intro…',
    'className'   => 'benefits__intro ani-top ani-fade',
  ]],
  ['core/group', [
    'className' => 'benefits__grid',
  ], [
    ['core/group', [
      'className' => 'benefits__item ani-top ani-fade',
    ], [
      ['core/heading', [
        'level'       => 3,
        'placeholder' => 'Benefit title…',
        'className'   => 'benefits__item-title',
      ]],
      ['core/paragraph', [
        'placeholder' => 'Benefit text…',
        'className'   => 'benefits__item-text',
      ]],
    ]],
  ]],
  ['core/group', [
    'className' => 'benefits__callout ani-top ani-fade',
  ], [
    ['core/group', [
      'className' => 'benefits__callout-text',
    ], [
      ['core/heading', [
        'level'       => 3,
        'placeholder' => 'Call-out heading…',
      ]],
      ['core/paragraph', [
        'placeholder' => 'Call-out text…',
      ]],
    ]],
    ['core/buttons', [], [
      ['core/button', [
        'className' => 'introduction__button position-relative text-uppercase',
      ]],
    ]],
  ]],
];
?>

<section <?= $attrs; ?>>
  <div class="container">
    <InnerBlocks
      allowedBlocks="<?php echo esc_attr( wp_json_encode($allowed_blocks) ); ?>"
      template="<?php echo esc_attr( wp_json_encode($template) ); ?>"
    />
  </div>
</section>
