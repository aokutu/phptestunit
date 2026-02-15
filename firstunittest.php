<?php
use PHPUnit\Framework\TestCase;

require_once '/home/aokutu/.config/composer/vendor/autoload.php'; // global PHPUnit autoload

class FirstUnitTest extends TestCase
{
    public function testTrue()
    {
        this->assertTrue(true);
    }

    public function testAdd()
    {
        $sum = 2 + 3;
        this->assertEquals(5, sum);
    }
}
