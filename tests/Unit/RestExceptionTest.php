<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use Exception;
use JeffreyBostoen\iTopRestService\RestException;
use PHPUnit\Framework\TestCase;
use stdClass;

final class RestExceptionTest extends TestCase {

	public function testConstructorWiresMessageCodePreviousAndResponse() : void {

		$oPrevious = new Exception('Previous');
		$oResponse = new stdClass();
		$oResponse->code = 10;
		$oResponse->message = 'Something went wrong';

		$oException = new RestException('Something went wrong', 10, $oPrevious, $oResponse);

		$this->assertSame('Something went wrong', $oException->getMessage());
		$this->assertSame(10, $oException->getCode());
		$this->assertSame($oPrevious, $oException->getPrevious());
		$this->assertSame($oResponse, $oException->GetResponse());

	}

	public function testGetResponseReturnsNullWhenNotProvided() : void {

		$oException = new RestException('No response');

		$this->assertNull($oException->GetResponse());

	}

	public function testFromResponseBuildsExceptionFromApiResponse() : void {

		$oResponse = new stdClass();
		$oResponse->code = 99;
		$oResponse->message = 'Object not found';

		$oException = RestException::FromResponse($oResponse);

		$this->assertSame('Object not found', $oException->getMessage());
		$this->assertSame(99, $oException->getCode());
		$this->assertSame($oResponse, $oException->GetResponse());

	}

	public function testGetResponseAsJsonReturnsEncodedResponse() : void {

		$oResponse = new stdClass();
		$oResponse->code = 5;
		$oResponse->message = 'Error';

		$oException = RestException::FromResponse($oResponse);

		$this->assertJsonStringEqualsJsonString(json_encode($oResponse), $oException->GetResponseAsJSON());

	}

}
