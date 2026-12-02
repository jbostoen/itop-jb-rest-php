<?php

namespace JeffreyBostoen\iTopRestService\Tests\Integration;

use JeffreyBostoen\iTopRestService\Service;

final class ShortcutMethodsTest extends RestEndpointTestCase {

	private function CreateService() : Service {

		return (new Service(static::GetBaseUrl(), 'admin', 'admin'))
			->SetUserDisplayName('Automated Test');

	}

	public function testCreateSendsOperationClassFieldsAndDefaultComment() : void {

		$oResponse = $this->CreateService()->Create([
			'class' => 'Person',
			'fields' => ['name' => 'Doe'],
		]);

		$this->assertSame('core/create', $oResponse->received->operation);
		$this->assertSame('Person', $oResponse->received->class);
		$this->assertSame('Doe', $oResponse->received->fields->name);
		$this->assertSame('Created by Automated Test', $oResponse->received->comment);

	}

	public function testGetDerivesClassFromOqlKey() : void {

		$oResponse = $this->CreateService()->Get([
			'key' => 'SELECT Person',
		]);

		$this->assertSame('core/get', $oResponse->received->operation);
		$this->assertSame('Person', $oResponse->received->class);
		$this->assertSame('SELECT Person', $oResponse->received->key);

	}

	public function testUpdateSendsKeyFieldsAndDefaultComment() : void {

		$oResponse = $this->CreateService()->Update([
			'class' => 'Person',
			'key' => 1,
			'fields' => ['name' => 'Doe'],
		]);

		$this->assertSame('core/update', $oResponse->received->operation);
		$this->assertSame(1, $oResponse->received->key);
		$this->assertSame('Updated by Automated Test', $oResponse->received->comment);

	}

	public function testDeleteSendsSimulateDefaultAndComment() : void {

		$oResponse = $this->CreateService()->Delete([
			'class' => 'Person',
			'key' => 1,
		]);

		$this->assertSame('core/delete', $oResponse->received->operation);
		$this->assertFalse($oResponse->received->simulate);
		$this->assertSame('Deleted by Automated Test', $oResponse->received->comment);

	}

	public function testApplyStimulusSendsStimulusAndFields() : void {

		$oResponse = $this->CreateService()->ApplyStimulus([
			'class' => 'UserRequest',
			'key' => 1,
			'fields' => ['status' => 'resolved'],
			'stimulus' => 'ev_resolve',
		]);

		$this->assertSame('core/apply_stimulus', $oResponse->received->operation);
		$this->assertSame('ev_resolve', $oResponse->received->stimulus);

	}

	public function testCheckCredentialsSendsUserAndPassword() : void {

		$oResponse = $this->CreateService()->CheckCredentials();

		$this->assertSame('core/check_credentials', $oResponse->received->operation);
		$this->assertSame('admin', $oResponse->received->user);
		$this->assertSame('admin', $oResponse->received->password);

	}

}
