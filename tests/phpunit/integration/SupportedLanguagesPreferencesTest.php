<?php

namespace MediaWiki\Extension\SupportedLanguages\Tests;

use MediaWiki\Tests\Specials\SpecialPageTestBase;

/**
 * @group SupportedLanguages
 * @group Database
 * @covers \MediaWiki\Extension\SupportedLanguages\Hooks
 * @covers \MediaWiki\Extension\SupportedLanguages\SupportedLanguagesPreferencesFactory
 */
class SupportedLanguagesPreferencesTest extends SpecialPageTestBase {

	protected function newSpecialPage() {
		return $this->getServiceContainer()->getSpecialPageFactory()->getPage( 'Preferences' );
	}

	public function testLanguageOptionsFollowConfiguration(): void {
		$this->overrideConfigValue( 'SupportedLanguagesList', null );
		$user = $this->getTestUser()->getUser();

		[ $html ] = $this->executeSpecialPage( '', null, 'en', $user );
		$this->assertStringContainsString( 'value="fa"', $html );

		$this->overrideConfigValue( 'SupportedLanguagesList', [ 'en' ] );
		$this->getServiceContainer()->resetServiceForTesting( 'PreferencesFactory' );

		[ $html ] = $this->executeSpecialPage( '', null, 'en', $user );
		$this->assertStringNotContainsString( 'value="fa"', $html );
		$this->assertStringContainsString( 'value="en"', $html );
	}
}
