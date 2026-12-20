<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     *
     * @return void
     */
    public function test_home_redirects_to_orders()
    {
        $response = $this->get('/');

        $response->assertRedirect('/orders');
    }
}
