<?php

declare(strict_types=1);

use App\Http\Controllers\Auth\LogoutController;

mutates(LogoutController::class);

test('logs the user out', function () {
    $this->asAdmin()
        ->withSession([
            'foo' => 'bar',
        ]);

    $oldToken = session()->token();

    $this->assertNotEmpty(session()->get('foo'));
    $this->assertNotEmpty($oldToken);

    $response = $this->post(route('auth.logout'));

    $newToken = session()->token();

    $response->assertRedirectToRoute('index')
        ->assertInertiaFlash('success');

    $this->assertNotEmpty($newToken);
    $this->assertNotEquals($oldToken, $newToken);

    $this->assertNull(session()->get('foo'));

    $this->assertGuest();
});
