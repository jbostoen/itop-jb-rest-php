<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use JeffreyBostoen\iTopRestService\Service;
use PHPUnit\Framework\TestCase;

final class TraceTest extends TestCase {

	private string $sTraceFile;

	protected function setUp() : void {

		$this->sTraceFile = tempnam(sys_get_temp_dir(), 'itop_rest_trace_');
		unlink($this->sTraceFile);

	}

	protected function tearDown() : void {

		if(is_file($this->sTraceFile)) {
			unlink($this->sTraceFile);
		}

	}

	private function CreateService() : Service {

		return new Service('http://localhost/rest.php', 'admin', 'password');

	}

	public function testDoesNothingWhenNoTraceFileIsConfigured() : void {

		$this->CreateService()->Trace('This should not be written anywhere.');

		$this->assertFileDoesNotExist($this->sTraceFile);

	}

	public function testWritesPlainMessageToTraceFile() : void {

		$oService = $this->CreateService()->SetTraceLogFileName($this->sTraceFile);
		$oService->Trace('Plain message');

		$this->assertStringContainsString('Plain message', file_get_contents($this->sTraceFile));

	}

	public function testSubstitutesSprintfArguments() : void {

		$oService = $this->CreateService()->SetTraceLogFileName($this->sTraceFile);
		$oService->Trace('Url: %1$s', 'http://localhost/rest.php');

		$this->assertStringContainsString('Url: http://localhost/rest.php', file_get_contents($this->sTraceFile));

	}

	/**
	 * Regression test for the "Trace log issue when using OQL queries with a
	 * percent sign" fix: a literal '%' in the message, with no extra sprintf
	 * arguments, must not be run through sprintf().
	 */
	public function testDoesNotChokeOnLiteralPercentSignWithoutArguments() : void {

		$oService = $this->CreateService()->SetTraceLogFileName($this->sTraceFile);
		$oService->Trace('SELECT Person WHERE name LIKE "%smith%"');

		$this->assertStringContainsString('SELECT Person WHERE name LIKE "%smith%"', file_get_contents($this->sTraceFile));

	}

}
