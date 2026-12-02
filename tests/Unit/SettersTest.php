<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use Exception;
use JeffreyBostoen\iTopRestService\Service;
use PHPUnit\Framework\TestCase;
use ReflectionProperty;

final class SettersTest extends TestCase {

	private function CreateService() : Service {

		return new Service('http://localhost/rest.php', 'admin', 'password');

	}

	private function ReadPrivateProperty(Service $oService, string $sProperty) {

		$oProperty = new ReflectionProperty(Service::class, $sProperty);
		$oProperty->setAccessible(true);

		return $oProperty->getValue($oService);

	}

	public function testFluentSettersReturnTheServiceInstance() : void {

		$oService = $this->CreateService();

		$this->assertSame($oService, $oService->SetUrl('http://localhost/rest.php'));
		$this->assertSame($oService, $oService->SetUserLogin('admin'));
		$this->assertSame($oService, $oService->SetPassword('password'));
		$this->assertSame($oService, $oService->SetVersion('1.3'));
		$this->assertSame($oService, $oService->SetOutputFields('*'));
		$this->assertSame($oService, $oService->SetUserDisplayName('iTop REST'));
		$this->assertSame($oService, $oService->SetSupportBasicAuth(true));
		$this->assertSame($oService, $oService->SetSkipCertificateCheck(false));
		$this->assertSame($oService, $oService->SetTraceLogFileName(null));
		$this->assertSame($oService, $oService->SetTimeout(30));

	}

	public function testSetUserDisplayNameRejectsEmptyString() : void {

		$this->expectException(Exception::class);
		$this->expectExceptionMessage('The user display name can not be empty.');

		$this->CreateService()->SetUserDisplayName('');

	}

	public function testSettersActuallyUpdateInternalState() : void {

		$oService = $this->CreateService();
		$oService->SetUrl('http://example.test/rest.php');
		$oService->SetUserLogin('bob');
		$oService->SetPassword('s3cr3t');
		$oService->SetVersion('1.4');
		$oService->SetOutputFields('id,name');
		$oService->SetTimeout(5);
		$oService->SetSkipCertificateCheck(true);
		$oService->SetSupportBasicAuth(false);

		$this->assertSame('http://example.test/rest.php', $this->ReadPrivateProperty($oService, 'sUrl'));
		$this->assertSame('bob', $this->ReadPrivateProperty($oService, 'sUserLogin'));
		$this->assertSame('s3cr3t', $this->ReadPrivateProperty($oService, 'sPassword'));
		$this->assertSame('1.4', $this->ReadPrivateProperty($oService, 'sVersion'));
		$this->assertSame('id,name', $this->ReadPrivateProperty($oService, 'sOutputFields'));
		$this->assertSame(5, $this->ReadPrivateProperty($oService, 'iTimeout'));
		$this->assertTrue($this->ReadPrivateProperty($oService, 'bSkipCertificateCheck'));
		$this->assertFalse($this->ReadPrivateProperty($oService, 'bSupportBasicAuth'));

	}

}
