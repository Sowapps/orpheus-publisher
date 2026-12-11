<?php
/**
 * FixtureInterface
 */

namespace Orpheus\Publisher\Fixture;

/**
 * The FixtureInterface interface
 * 
 * This interface is used to register fixtures.
 * @package orpheus-publisher
 */
interface FixtureInterface {
	
	/**
	 * Load fixtures
	 */
	public static function loadFixtures();
	
}
