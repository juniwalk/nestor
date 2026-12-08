<?php declare(strict_types=1);

/**
 * @copyright Martin Procházka (c) 2026
 * @license   MIT License
 */

namespace JuniWalk\Tests\Files;

use Nette\Security\IIdentity;
use Nette\Security\UserStorage;

class TestUserStorage implements UserStorage
{
	public function saveAuthentication(IIdentity $identity): void {}
	public function clearAuthentication(bool $clearIdentity): void {}
	public function getState(): array { return [false, null, null]; }
	public function setExpiration(?string $expire, bool $clearIdentity): void {}
}
