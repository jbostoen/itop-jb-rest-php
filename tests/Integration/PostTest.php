<?php

namespace JeffreyBostoen\iTopRestService\Tests\Integration;

use Exception;
use JeffreyBostoen\iTopRestService\RestException;
use JeffreyBostoen\iTopRestService\Service;

final class PostTest extends RestEndpointTestCase {

	private function CreateService(string $sMode = 'normal') : Service {

		return new Service(static::GetBaseUrl($sMode), 'admin', 'admin');

	}

	public function testSuccessfulResponseIsDecoded() : void {

		$oResponse = $this->CreateService()->Post(['operation' => 'core/get', 'class' => 'Person', 'key' => 'SELECT Person']);

		$this->assertSame(0, $oResponse->code);
		$this->assertSame('core/get', $oResponse->received->operation);

	}

	/**
	 * Regression test for the RestException path: an iTop-style error response
	 * (non-zero code) must surface as a RestException carrying the code, message
	 * and raw response.
	 */
	public function testErrorResponseThrowsRestExceptionWithCodeAndMessage() : void {

		$oService = $this->CreateService('error');

		try {
			$oService->Post(['operation' => 'core/get', 'class' => 'Person', 'key' => 1]);
			$this->fail('Expected a RestException to be thrown.');
		}
		catch(RestException $oException) {
			$this->assertSame(123, $oException->getCode());
			$this->assertSame('Simulated error', $oException->getMessage());
			$this->assertSame(123, $oException->GetResponse()->code);
		}

	}

	public function testEmptyResponseThrowsException() : void {

		$this->expectException(Exception::class);
		$this->expectExceptionMessageMatches('/SSL\/TLS/');

		$this->CreateService('empty')->Post(['operation' => 'core/get']);

	}

	public function testMalformedJsonResponseThrowsException() : void {

		$this->expectException(Exception::class);
		$this->expectExceptionMessageMatches('/Unable to decode/');

		$this->CreateService('malformed')->Post(['operation' => 'core/get']);

	}

	/**
	 * Regression test for issue #5: connection failures used to always blame
	 * the SSL/TLS check, regardless of the actual cause.
	 */
	public function testUnreachableHostThrowsCurlErrorException() : void {

		$oService = (new Service('http://127.0.0.1:1/rest.php', 'admin', 'admin'))
			->SetTimeout(2);

		$this->expectException(Exception::class);
		$this->expectExceptionMessageMatches('/cURL error/');

		$oService->Post(['operation' => 'core/get']);

	}

	public function testBasicAuthHeaderIsSentByDefault() : void {

		$oResponse = $this->CreateService()->Post(['operation' => 'core/get']);

		$this->assertTrue($oResponse->received->has_basic_auth_header);
		$this->assertSame('admin', $oResponse->received->php_auth_user);

	}

	public function testBasicAuthCanBeDisabled() : void {

		$oService = $this->CreateService()->SetSupportBasicAuth(false);
		$oResponse = $oService->Post(['operation' => 'core/get']);

		$this->assertFalse($oResponse->received->has_basic_auth_header);

	}

	public function testCredentialsAndVersionArePosted() : void {

		$oService = $this->CreateService()->SetVersion('1.4');
		$oResponse = $oService->Post(['operation' => 'core/get']);

		$this->assertSame('1.4', $oResponse->received->version);
		$this->assertSame('admin', $oResponse->received->auth_user);
		$this->assertSame('admin', $oResponse->received->auth_pwd);

	}

	/**
	 * Regression test for issue #5: Post() used to have no timeout at all and
	 * could hang indefinitely against an unresponsive endpoint. Kept last in
	 * this class, since the fixture server keeps "sleeping" server-side for a
	 * moment after the client gives up.
	 */
	public function testTimeoutIsEnforced() : void {

		$oService = $this->CreateService('slow')->SetTimeout(1);

		$fStart = microtime(true);

		try {
			$oService->Post(['operation' => 'core/get']);
			$this->fail('Expected a cURL timeout exception.');
		}
		catch(Exception $oException) {
			$fDuration = microtime(true) - $fStart;
			$this->assertLessThan(2.5, $fDuration, "Post() should time out well before the fixture server's sleep completes.");
			$this->assertStringContainsString('cURL error', $oException->getMessage());
		}

	}

}
