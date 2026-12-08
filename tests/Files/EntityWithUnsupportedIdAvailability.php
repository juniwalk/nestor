<?php declare(strict_types=1);

/**
 * @copyright Martin Procházka (c) 2026
 * @license   MIT License
 */

namespace JuniWalk\Tests\Files;

use Doctrine\ORM\Mapping as ORM;
use JuniWalk\ORM\Entity\Interfaces\Identified;
use LogicException;

#[ORM\Entity]
class EntityWithUnsupportedIdAvailability implements Identified
{
	public int $getIdCalls = 0;

	public function __construct(
		#[ORM\Id, ORM\Column(type: 'integer')]
		private int $id,
		#[ORM\Column(type: 'string')]
		private string $name,
	) {
	}


	public function getId(): int
	{
		$this->getIdCalls++;
		return $this->id;
	}


	public function getName(): string
	{
		return $this->name;
	}


	public function isIdAvailable(): bool
	{
		throw new LogicException('ID availability is not supported');
	}
}
