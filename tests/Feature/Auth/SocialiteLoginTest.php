<?php

use App\Models\User;
use App\Notifications\ApprovalPendingNotification;
use Illuminate\Support\Facades\Notification;
use Laravel\Socialite\Facades\Socialite;

test('pending google users receive an approval email even when the account already exists', function () {
    Notification::fake();

    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@gmail.com',
        'provider' => 'google',
        'provider_id' => 'google-123',
        'is_approved' => false,
    ]);

    $socialiteUser = mock();
    $socialiteUser->shouldReceive('getId')->andReturn('google-123');
    $socialiteUser->shouldReceive('getName')->andReturn('Test User');
    $socialiteUser->shouldReceive('getEmail')->andReturn('test@gmail.com');

    $socialiteDriver = mock();
    $socialiteDriver->shouldReceive('stateless')->andReturnSelf();
    $socialiteDriver->shouldReceive('user')->andReturn($socialiteUser);

    Socialite::shouldReceive('driver')->with('google')->andReturn($socialiteDriver);

    $response = $this->get(route('google.callback'));

    $response->assertRedirect(route('login'));
    Notification::assertSentTo($user->fresh(), ApprovalPendingNotification::class);
});
