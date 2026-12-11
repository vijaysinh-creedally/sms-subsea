<?php
use Extended\ACF\Fields\Image;
use Extended\ACF\Fields\Link;
use Extended\ACF\Fields\Repeater;
use Extended\ACF\Fields\Text;
use Extended\ACF\Location;

$block_name = 'assets';

return register_extended_field_group([
	'title'  => 'Assets Block',
	'key'    => 'group_' . $block_name,
	'fields' => [
		Repeater::make(__('Asset cards', 'sms'), 'cards')
			->fields([
				Image::make(__('Image', 'sms'), 'image')
					->helperText(__('Shown at 4:3.', 'sms'))
					->format('id'),
				Text::make(__('Title', 'sms'), 'title')
					->required(),
				Text::make(__('Text', 'sms'), 'text'),
				Text::make(__('Spec line', 'sms'), 'meta')
					->helperText(__('Short mono line at the foot of the card, e.g. "48″ max pipeline diameter".', 'sms')),
				Link::make(__('Link', 'sms'), 'link'),
			])
			->layout('block')
			->button(__('Add asset', 'sms')),
		Link::make(__('Button', 'sms'), 'button')
			->helperText(__('Outline button under the cards, e.g. "View our assets".', 'sms')),
	],
	'location' => [
		Location::where('block', 'sms/assets'),
	],
]);
