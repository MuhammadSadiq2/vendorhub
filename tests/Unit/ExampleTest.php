<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;
use InvalidArgumentException;
class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_that_true_is_true(): void
    {
        $this->assertTrue(true);
    }

    public function test_that_seven_plus_five_is_twelve()
    {
        $sum = 7 + 5;

        $this->assertEquals(12 ,$sum);
    }

    public function test_invalid_age()
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('Invalid age');
        
       throw new InvalidArgumentException('Invalid age');
    }

    public function test_few_tests()
    {
        $user = [
            'name' => 'Ahmed',
            'email' => 'ahmed@example.com',
            'role' => 'admin',
        ];

        $this->assertArrayHasKey('email' , $user);
        $this->assertArrayNotHasKey('password' , $user);
        $this->assertSame('admin' , $user['role']);
    }
}
