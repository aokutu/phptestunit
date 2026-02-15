<?php
use PHPUnit\Framework\TestCase;

// Include your PHP code
require_once __DIR__ . '/start.php';

/**
 * Class StartTest
 * Tests the welcomeMessage() function.
 */
class StartTest extends TestCase
{
    /**
     * Test that welcomeMessage() returns the correct string.
     */
    public function testWelcomeMessage()
    {
        $this->assertEquals("WELCOME HOME", welcomeMessage());
    }
}

/**
 * Class StudentTest
 * Tests the Student class.
 */
class StudentTest extends TestCase
{
    /**
     * Test that the Student name property can be set to "andrew".
     */
    public function testNames()
    {
        $student = new Student();
        $student->name = "andrew";

        // Assert that $student->name equals "andrew"
        $this->assertEquals("andrew", $student->name);
    }
}
