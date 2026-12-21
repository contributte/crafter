<?php declare(strict_types = 1);

namespace Contributte\Crafter\DI;

use Closure;
use Nette\DI\Container;

final class BetterContainer extends Container
{

	/**
	 * @param class-string $class
	 */
	public function service(string $class, Closure $factory): void
	{
		$this->addService($class, fn () => $this->callMethod($factory));

		$this->wiring[$class] = [0 => [$class]];
	}

}
