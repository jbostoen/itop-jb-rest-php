<?php

namespace JeffreyBostoen\iTopRestService\Tests\Unit;

use Exception;
use JeffreyBostoen\iTopRestService\Service;
use PHPUnit\Framework\TestCase;

final class PrepareFileTest extends TestCase {

	private string $sTempFile;

	protected function setUp() : void {

		$this->sTempFile = tempnam(sys_get_temp_dir(), 'itop_rest_test_');
		file_put_contents($this->sTempFile, 'Hello, iTop!');

	}

	protected function tearDown() : void {

		if(is_file($this->sTempFile)) {
			unlink($this->sTempFile);
		}

	}

	private function CreateService() : Service {

		return new Service('http://localhost/rest.php', 'admin', 'password');

	}

	public function testPreparesAnExistingFile() : void {

		$aResult = $this->CreateService()->PrepareFile($this->sTempFile);

		$this->assertSame('Hello, iTop!', base64_decode($aResult['data']));
		$this->assertSame(basename($this->sTempFile), $aResult['filename']);
		$this->assertIsString($aResult['mimetype']);
		$this->assertNotSame('', $aResult['mimetype']);
		$this->assertSame(0, $aResult['downloads_count']);

	}

	/**
	 * Regression test for issue #7: a missing file used to silently produce a
	 * bogus payload (empty data, mimetype === false) instead of throwing.
	 */
	public function testThrowsWhenFileDoesNotExist() : void {

		$this->expectException(Exception::class);
		$this->expectExceptionMessageMatches('/Unable to read file/');

		$this->CreateService()->PrepareFile($this->sTempFile . '_does_not_exist');

	}

}
