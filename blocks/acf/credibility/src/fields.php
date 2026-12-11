<?php
use Extended\ACF\Fields\TrueFalse;
use Extended\ACF\Fields\Text;
use Extended\ACF\Fields\Image;
use Extended\ACF\Fields\Repeater;
use Extended\ACF\Fields\Select;
use Extended\ACF\Fields\Number;
use Extended\ACF\Fields\Textarea;
use Extended\ACF\Fields\Link;
use Extended\ACF\Location;

$block_name = 'credibility';

return register_extended_field_group([
    'title' => 'Credibility Block',
    'key'   => 'group_' . $block_name,
    'fields' => [
        TrueFalse::make(__('Hide Top curve?', 'sms'))
			->default(false),
        TrueFalse::make(__('Show figure indexes', 'sms'), 'show_figure_index')
            ->helperText(__('Shows the A.01, A.02 … label above each stat. Turn off to hide them all.', 'sms'))
            ->default(true)
            ->stylized(),
        Select::make(__('Stats per row', 'sms'), 'stats_columns')
            ->helperText(__('Number of stat cards per row on desktop.', 'sms'))
            ->choices(['4' => '4', '3' => '3'])
            ->default('4'),
        Repeater::make('Stats', 'stats')
            ->fields([
                Text::make('Value', 'value')
                    ->required(),
                Text::make('Preffix', 'preffix'),
                Text::make('Suffix', 'suffix'),
                Text::make('Label', 'label')
                    ->required(),
                TrueFalse::make(__('Show figure index', 'sms'), 'show_index')
                    ->helperText(__('Turn off to hide the A.0X label on this stat only.', 'sms'))
                    ->default(true)
                    ->stylized(),
            ])
            ->layout('block')
            ->button('Add Stat'),
        Textarea::make(__('Logos label', 'sms'), 'logos_label')
            ->helperText(__('Shows the logos as a compact accreditation strip with this label on the left, e.g. "Accredited, audited and verified". Leave empty for the large logo grid.', 'sms'))
            ->rows(2)
            ->newLines('br'),
        Link::make(__('Logos link', 'sms'), 'logos_link')
            ->helperText(__('Optional link under the strip label, e.g. "View all".', 'sms')),
        Repeater::make('Logos', 'logos')
            ->fields([
                Image::make('Logo Image', 'image')
                    ->required(),
                Text::make('Alt Text', 'alt'),
                Number::make(__('Height (px)', 'sms'), 'height')
                    ->helperText(__('Strip only. Leave empty for 46px.', 'sms'))
                    ->min(16)
                    ->max(120),
            ])
            ->layout('table')
            ->button('Add Logo')
    ],
    'location' => [
        Location::where('block', 'sms/credibility'),
    ],
]);