<?php

/*
 * This file is part of flarum-lang/german.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

return [
	new FlarumLang\Utils\Extend\LanguagePackWithVariants([
		'label' => 'Sprachstil',
		'variants' => [
			'informal' => 'Standard',
			'formal' => 'Formell',
		],
		'defaultVariant' => 'informal',
	]),
];
