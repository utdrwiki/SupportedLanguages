<?php
namespace MediaWiki\Extension\SupportedLanguages;

use MediaWiki\Config\ServiceOptions;
use MediaWiki\Hook\MediaWikiServicesHook;
use MediaWiki\MediaWikiServices;
use MediaWiki\Preferences\DefaultPreferencesFactory;
use MediaWiki\Preferences\PreferencesFactory;

class Hooks implements MediaWikiServicesHook {
	/** @inheritDoc */
	public function onMediaWikiServices( $services ): void {
		$services->redefineService( 'PreferencesFactory', static function (
			MediaWikiServices $services
		): PreferencesFactory {
			return new SupportedLanguagesPreferencesFactory(
				$services->getMainConfig()->get( 'SupportedLanguagesList' ),
				new ServiceOptions(
					DefaultPreferencesFactory::CONSTRUCTOR_OPTIONS,
					$services->getMainConfig()
				),
				$services->getContentLanguage(),
				$services->getAuthManager(),
				$services->getLinkRendererFactory()->create(),
				$services->getNamespaceInfo(),
				$services->getPermissionManager(),
				$services->getLanguageConverterFactory()->getLanguageConverter(),
				$services->getLanguageNameUtils(),
				$services->getHookContainer(),
				$services->getUserOptionsManager(),
				$services->getLanguageConverterFactory(),
				$services->getParserFactory(),
				$services->getSkinFactory(),
				$services->getUserGroupManager(),
				$services->getSignatureValidatorFactory()
			);
		} );
	}
}
