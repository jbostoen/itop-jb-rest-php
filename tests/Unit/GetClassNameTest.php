<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use Exception;
use JeffreyBostoen\iTopRestService\Service;
use PHPUnit\Framework\TestCase;
use ReflectionMethod;

/**
 * Tests the private Service::GetClassName() helper via reflection.
 */
final class GetClassNameTest extends TestCase {

	private function CreateService() : Service {

		return new Service('http://localhost/rest.php', 'admin', 'password');

	}

	private function InvokeGetClassName(Service $oService, array $aInput) : string {

		$oMethod = new ReflectionMethod(Service::class, 'GetClassName');
		$oMethod->setAccessible(true);

		return $oMethod->invoke($oService, $aInput);

	}

	public function testExplicitClassWinsOverKey() : void {

		$sClassName = $this->InvokeGetClassName($this->CreateService(), [
			'class' => 'Organization',
			'key' => 'SELECT Person',
		]);

		$this->assertSame('Organization', $sClassName);

	}

	public function testDerivesClassFromSimpleOqlQuery() : void {

		$sClassName = $this->InvokeGetClassName($this->CreateService(), [
			'key' => 'SELECT Person',
		]);

		$this->assertSame('Person', $sClassName);

	}

	public function testDerivesClassFromOqlQueryWithWhereClause() : void {

		$sClassName = $this->InvokeGetClassName($this->CreateService(), [
			'key' => 'SELECT Person WHERE first_name = "John"',
		]);

		$this->assertSame('Person', $sClassName);

	}

	public function testThrowsWhenKeyIsIntegerWithoutClass() : void {

		$this->expectException(Exception::class);

		$this->InvokeGetClassName($this->CreateService(), [
			'key' => 1,
		]);

	}

	public function testThrowsWhenKeyIsArrayWithoutClass() : void {

		$this->expectException(Exception::class);

		$this->InvokeGetClassName($this->CreateService(), [
			'key' => ['first_name' => 'John'],
		]);

	}

	/**
	 * Regression test for issue #6: neither 'class' nor 'key' being set used to
	 * trigger a PHP "Undefined array key" warning before the intended exception
	 * was thrown.
	 */
	public function testThrowsCleanlyWithoutPhpWarningWhenNeitherClassNorKeyIsSet() : void {

		$bWarningTriggered = false;

		set_error_handler(function() use (&$bWarningTriggered) {
			$bWarningTriggered = true;
			return true;
		}, E_WARNING);

		try {
			$this->InvokeGetClassName($this->CreateService(), ['fields' => []]);
			$this->fail('Expected an Exception to be thrown.');
		}
		catch(Exception $oException) {
			$this->assertStringContainsString('not set', $oException->getMessage());
		}
		finally {
			restore_error_handler();
		}

		$this->assertFalse($bWarningTriggered, 'GetClassName() should not trigger a PHP warning when class and key are both missing.');

	}

}
