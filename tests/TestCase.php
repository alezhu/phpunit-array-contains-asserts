<?php

namespace Alezhu\PHPUnitArrayContainsAsserts\Tests;

 use PHPUnit\Framework\TestCase as PHPUnitTestCase;

 /**
  * @method void expectExceptionMessage(string $message)
  * @method void expectExceptionMessageIs(string $message)
  */
class TestCase extends PHPUnitTestCase
{
    public function __call(string $name, array $arguments): mixed
    {
        if ($name === 'expectExceptionMessage') {
            $this->expectExceptionMessageIs(...$arguments);
        }

        if (method_exists(parent::class, '__call')) {
            return parent::__call($name, $arguments);
        }

        throw new \BadMethodCallException(sprintf('Call to undefined method %s::%s()', static::class, $name));
    }

}
