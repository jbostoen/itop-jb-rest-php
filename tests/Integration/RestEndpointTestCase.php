<?php

namespace JeffreyBostoen\iTopRestService\Tests\Integration;

use PHPUnit\Framework\TestCase;

/**
 * Base class for integration tests that need a running fake iTop REST/JSON
 * endpoint. Starts PHP's built-in web server against tests/Fixtures for the
 * duration of the test class, so the full Service::Post() cURL round-trip
 * can be exercised without a real iTop instance.
 */
abstract class RestEndpointTestCase extends TestCase {

	/** @var resource|null */
	private static $rServerProcess = null;

	protected static string $sHost = '127.0.0.1';
	protected static int $iPort = 8391;

	public static function setUpBeforeClass() : void {

		$sFixtureDir = dirname(__DIR__) . '/Fixtures';

		$aCommand = [
			PHP_BINARY,
			'-S',
			sprintf('%s:%d', static::$sHost, static::$iPort),
			'-t',
			$sFixtureDir,
		];

		static::$rServerProcess = proc_open($aCommand, [
			0 => ['pipe', 'r'],
			1 => ['pipe', 'w'],
			2 => ['pipe', 'w'],
		], $aPipes, $sFixtureDir);

		if(is_resource(static::$rServerProcess) === false) {
			static::fail('Unable to start the PHP built-in test server.');
		}

		$fDeadline = microtime(true) + 5;

		while(microtime(true) < $fDeadline) {

			$rConnection = @fsockopen(static::$sHost, static::$iPort, $iErrno, $sErrstr, 0.2);

			if($rConnection !== false) {
				fclose($rConnection);
				return;
			}

			usleep(50000);

		}

		static::fail('The PHP built-in test server did not start in time.');

	}

	public static function tearDownAfterClass() : void {

		if(is_resource(static::$rServerProcess)) {
			proc_terminate(static::$rServerProcess);
			proc_close(static::$rServerProcess);
		}

	}

	protected static function GetBaseUrl(string $sMode = 'normal') : string {

		return sprintf('http://%s:%d/rest_endpoint.php?mode=%s', static::$sHost, static::$iPort, $sMode);

	}

}
