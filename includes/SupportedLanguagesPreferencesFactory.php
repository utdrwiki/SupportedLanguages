<?php

namespace MediaWiki\Extension\SupportedLanguages;

use MediaWiki\Context\IContextSource;
use MediaWiki\Preferences\DefaultPreferencesFactory;
use MediaWiki\User\User;

class SupportedLanguagesPreferencesFactory extends DefaultPreferencesFactory {
	/**
	 * @param ?array $supportedLanguages
	 * @param mixed ...$args
	 */
	public function __construct(
		private readonly ?array $supportedLanguages,
		...$args
	) {
		// @phan-suppress-next-line PhanParamTooFewUnpack
		parent::__construct( ...$args );
	}

	/** @inheritDoc */
	protected function profilePreferences(
		User $user, IContextSource $context, &$defaultPreferences
	) {
		parent::profilePreferences( $user, $context, $defaultPreferences );
		if ( $this->supportedLanguages !== null ) {
			$defaultPreferences['language']['languages'] = array_intersect_key(
				$defaultPreferences['language']['languages'],
				array_flip( $this->supportedLanguages )
			);
		}
	}
}
