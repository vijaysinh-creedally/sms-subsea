<?php

/**
 * Block Template: CTA Panel
 *
 * @param   array $block The block settings and attributes.
 * @param   string $content The block inner HTML (empty).
 * @param   bool $is_preview True during backend preview render.
 * @param   int $post_id The post ID the block is rendering content against.
 */

$attrs = get_block_wrapper_attributes(['class' => 'cta-panel position-relative overflow-hidden']);

$allowed_blocks = ['core/heading', 'core/paragraph', 'core/buttons','core/group'];

// Left: kicker, heading, text and two buttons. Right: company card with
// address, T/M phone lines and square social links.
$template = [
    ['core/group', [
        'className' => 'container',
    ], [
        ['core/group', [
            'className' => 'cta-panel__section cta-panel__section--left ani-top ani-fade',
        ], [
            ['core/paragraph', [
                'content'   => "Let's talk",
                'className' => 'cta-panel__kicker',
            ]],
            ['core/heading', [
                'level'     => 2,
                'content'   => 'Your challenge. Our expertise.',
                'className' => 'cta-panel__heading',
            ]],
            ['core/paragraph', [
                'content'   => 'Contact <a href="mailto:sales@smssubsea.group">sales@smssubsea.group</a> or request a call back and we’ll call you.',
                'className' => 'cta-panel__text',
            ]],
            ['core/buttons', [
                'className' => 'cta-panel__buttons',
            ], [
                ['core/button', [
                    'text'      => 'Request a call back',
                    'url'       => '/contact-us/',
                    'className' => 'cta-panel__button is-style-sms-primary',
                ]],
                ['core/button', [
                    'text'      => 'Email us',
                    'url'       => 'mailto:sales@smssubsea.group',
                    'className' => 'cta-panel__button is-style-sms-secondary',
                ]],
            ]],
        ]],
        ['core/group', [
            'className' => 'cta-panel__section cta-panel__section--right ani-top',
        ], [
            ['core/heading', [
                'level'     => 3,
                'content'   => 'SMS Subsea',
                'className' => 'cta-panel__company',
            ]],
            ['core/paragraph', [
                'content'   => 'Neo House, Riverside Drive,<br>Aberdeen, AB11 7LH',
                'className' => 'cta-panel__address',
            ]],
            ['core/group', [
                'className' => 'cta-panel__phones',
            ], [
                ['core/paragraph', [
                    'content'   => '<span class="cta-panel__phone-label">T</span><a href="tel:08450130481">0845 013 0481</a>',
                    'className' => 'cta-panel__phone',
                ]],
                ['core/paragraph', [
                    'content'   => '<span class="cta-panel__phone-label">M</span><a href="tel:07977702552">07977 702 552</a>',
                    'className' => 'cta-panel__phone',
                ]],
            ]],
            ['core/group', [
                'className' => 'cta-panel__social',
            ], [
                ['core/image', [
                    'url'       => get_template_directory_uri() . '/assets/images/linkedin.svg',
                    'alt'       => 'LinkedIn',
                    'className' => 'cta-panel__social-link',
                ]],
                ['core/image', [
                    'url'       => get_template_directory_uri() . '/assets/images/x.svg',
                    'alt'       => 'X',
                    'className' => 'cta-panel__social-link',
                ]],
                ['core/image', [
                    'url'       => get_template_directory_uri() . '/assets/images/instagram.svg',
                    'alt'       => 'Instagram',
                    'className' => 'cta-panel__social-link',
                ]],
            ]],
        ]],
    ]],
];

?>

<section <?= $attrs ?> >
    <InnerBlocks
        allowedBlocks="<?php echo esc_attr(wp_json_encode($allowed_blocks)); ?>"
        template="<?php echo esc_attr(wp_json_encode($template)); ?>"
    />
</section>