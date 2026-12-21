<?php

namespace MediaWiki\Extension\WikiAutomations\Hook;

use MediaWiki\Extension\CodeEditor\Hooks\CodeEditorGetPageLanguageHook;

class EnableCodeEditor implements CodeEditorGetPageLanguageHook {
	private const string MODEL_AUTOMATION = 'automation';

	public function onCodeEditorGetPageLanguage( $title, &$lang, $model, $format ) {
		if ( $model === self::MODEL_AUTOMATION ) {
			$lang = 'json';

			return false;
		}

		return true;
	}
}
