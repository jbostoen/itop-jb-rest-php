<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use JeffreyBostoen\iTopRestService\Service;
use PHPUnit\Framework\TestCase;
use stdClass;

final class GetObjectsAsArrayTest extends TestCase {

	private function CreateService() : Service {

		return new Service('http://localhost/rest.php', 'admin', 'password');

	}

	public function testReturnsEmptyArrayWhenObjectsPropertyIsMissing() : void {

		$oResponse = new stdClass();

		$this->assertSame([], $this->CreateService()->GetObjectsAsArray($oResponse, true));

	}

	public function testReturnsEmptyArrayWhenObjectsIsNull() : void {

		$oResponse = new stdClass();
		$oResponse->objects = null;

		$this->assertSame([], $this->CreateService()->GetObjectsAsArray($oResponse, true));

	}

	public function testReturnsAssociativeArrayWithKeys() : void {

		$oResponse = new stdClass();
		$oResponse->objects = new stdClass();
		$oResponse->objects->{'Person::1'} = ['fields' => ['name' => 'Doe']];
		$oResponse->objects->{'Person::2'} = ['fields' => ['name' => 'Smith']];

		$aResult = $this->CreateService()->GetObjectsAsArray($oResponse, true);

		$this->assertSame(['Person::1', 'Person::2'], array_keys($aResult));

	}

	public function testReturnsSequentialArrayWithoutKeys() : void {

		$oResponse = new stdClass();
		$oResponse->objects = new stdClass();
		$oResponse->objects->{'Person::1'} = ['fields' => ['name' => 'Doe']];
		$oResponse->objects->{'Person::2'} = ['fields' => ['name' => 'Smith']];

		$aResult = $this->CreateService()->GetObjectsAsArray($oResponse, false);

		$this->assertSame([0, 1], array_keys($aResult));

	}

}
