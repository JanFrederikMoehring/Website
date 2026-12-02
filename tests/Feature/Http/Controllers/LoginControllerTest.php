<?php

declare(strict_types=1);

namespace Tests\Feature\Http\Controllers;

use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    public function testLoginReturnsOk(): void
    {
        $this->get(route('login'))->assertOk()->assertViewIs('login');
    }
}
