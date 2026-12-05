<?php

/*
 * This file is part of Factory Muffin Faker.
 *
 * (c) Graham Campbell <graham@alt-three.com>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

use League\FactoryMuffin\Faker\Facade as Faker;
use PHPUnit\Framework\TestCase;

/**
 * This is the faker test class.
 *
 * @author Graham Campbell <graham@alt-three.com>
 */
class FakerTest extends TestCase
{
    public function testGetGenerator()
    {
        $original = Faker::getGenerator();
        $new = Faker::setLocale('en_GB')->getGenerator();

        $this->assertInstanceOf('Faker\Generator', $original);
        $this->assertInstanceOf('Faker\Generator', $new);

        $this->assertFalse($original === $new);
    }

    public function testProviders()
    {
        $this->assertTrue(is_array($array = Faker::getProviders()));
        $this->assertSame(Faker::getGenerator(), Faker::addProvider($array[0])->getGenerator());
    }

    public function testFormat()
    {
        $this->assertInstanceOf('Closure', Faker::format('foo'));
        $this->assertInstanceOf('Closure', $sentence = Faker::word());
        $this->assertTrue(is_string($sentence()));
        $formatter = Faker::getFormatter('numberBetween');
        $this->assertSame(5, $formatter(5, 5));
    }

    public function testNamedArguments()
    {
        $result = call_user_func_array(['League\FactoryMuffin\Faker\Facade', 'numberBetween'], ['int1' => 42, 'int2' => 42]);

        $this->assertSame(42, $result());
    }

    public function testUnique()
    {
        $unique = Faker::unique(false, 5);
        $result = $unique->numberBetween(42, 42);

        $this->assertInstanceOf('League\FactoryMuffin\Faker\Faker', $unique);
        $this->assertSame(42, $result());

        try {
            $result();
            $this->assertFalse(true, 'An overflow exception was expected to be thrown.');
        } catch (OverflowException $exception) {
            $this->assertSame('Maximum retries of 5 reached without finding a unique value', $exception->getMessage());
        }
    }

    public function testOptionalFalse()
    {
        $optional = Faker::optional(0, 'foo');
        $result = $optional->numberBetween(42, 42);

        $this->assertInstanceOf('League\FactoryMuffin\Faker\Faker', $optional);
        $this->assertSame('foo', $result());
    }

    public function testOptionalTrue()
    {
        $optional = Faker::optional(100, 'foo');
        $result = $optional->numberBetween(42, 42);

        $this->assertInstanceOf('League\FactoryMuffin\Faker\Faker', $optional);
        $this->assertSame(42, $result());
    }

    public function testReset()
    {
        $original = Faker::instance();
        $new = Faker::reset();
        $this->assertInstanceOf('League\FactoryMuffin\Faker\Faker', $original);
        $this->assertInstanceOf('League\FactoryMuffin\Faker\Faker', $new);
        $this->assertNotEquals($original, $new);
    }
}
