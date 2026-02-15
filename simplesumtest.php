<?php
use PHPUnit\Framework\TestCase;

// Include your PHP code
require_once __DIR__ . '/simplesum.php';


class StartTest extends TestCase
{

    public function TestSimplesum(){


        $first =5;
        $second = 6;
        $total = Getsum($first,$second);

        $this->assertEquals(11,$total);


        
    }
}
?>