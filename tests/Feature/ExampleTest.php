<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_plain_http_is_redirected_to_https(): void
    {
        $this->get('http://localhost/login')
            ->assertRedirect('https://localhost/login');
    }

    public function test_login_redirects_to_the_admin_login(): void
    {
        $this->get('https://localhost/login')
            ->assertRedirect(route('voyager.login'));
    }
}
