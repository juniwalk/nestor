<?php declare(strict_types=1);

/**
 * @copyright Martin Procházka (c) 2026
 * @license   MIT License
 */

namespace JuniWalk\Tests\Cases;

require __DIR__ . '/../bootstrap.php';

use Doctrine\ORM\Tools\SchemaTool;
use JuniWalk\Nestor\Entity\Subscribers\ActivitySubscriber;
use JuniWalk\Tests\Files\EntityWithUnsupportedIdAvailability;
use JuniWalk\Tests\Files\TestDatabase;
use JuniWalk\Tests\Files\TestUserStorage;
use Nette\Security\User;
use Tester\Assert;
use Tester\TestCase;

class ActivitySubscriberTest extends TestCase
{
	public function testPersistEntityWithUnsupportedIdAvailability(): void
	{
		$db = new TestDatabase;
		$em = $db->entityManager;
		(new SchemaTool($em))->createSchema([$em->getClassMetadata(EntityWithUnsupportedIdAvailability::class)]);

		$em->getEventManager()->addEventSubscriber(new ActivitySubscriber(
			'{className} {action}',
			$db->chronicler,
			new User(new TestUserStorage),
			$em,
		));

		$entity = new EntityWithUnsupportedIdAvailability(42, 'Example');
		$em->persist($entity);
		$em->flush();

		$records = $db->fetchRecords();
		Assert::count(1, $records);
		Assert::same('create', $records[0]->getEvent());
		Assert::same(EntityWithUnsupportedIdAvailability::class, $records[0]->getTarget());
		Assert::same(42, $records[0]->getTargetId());
		Assert::same('Example', $records[0]->getParams()['name']);
		Assert::same(0, $entity->getIdCalls);

		$persisted = $em->find(EntityWithUnsupportedIdAvailability::class, 42);
		Assert::notNull($persisted);
		Assert::same('Example', $persisted->getName());
	}
}

(new ActivitySubscriberTest)->run();
