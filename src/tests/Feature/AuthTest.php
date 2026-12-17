<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Request;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_and_login_pages_are_available_to_guests(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('ログインはこちら');

        $this->get('/login')
            ->assertOk()
            ->assertSee('ユーザー登録はこちら');
    }

    public function test_registration_creates_and_authenticates_a_user(): void
    {
        $response = $this->post('/register', [
            'name' => 'Demo User',
            'email' => 'demo@example.test',
            'password' => 'demo-pass-123',
            'password_confirmation' => 'demo-pass-123',
        ]);

        $response->assertRedirect('/entries');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Demo User',
            'email' => 'demo@example.test',
        ]);
    }

    public function test_registration_displays_the_specified_validation_messages(): void
    {
        User::factory()->create(['email' => 'taken@example.test']);

        $response = $this->from('/register')->post('/register', [
            'name' => '',
            'email' => '',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertSessionHas('errors', function ($errors) {
            return $errors->first('name') === '名前を入力してください'
                && $errors->first('email') === 'メールアドレスを入力してください'
                && $errors->first('password') === 'パスワードは8文字以上で入力してください';
        });

        $response = $this->from('/register')->post('/register', [
            'name' => 'Demo User',
            'email' => 'not-an-email',
            'password' => 'valid-pass-123',
            'password_confirmation' => 'valid-pass-123',
        ]);

        $response->assertSessionHas('errors', function ($errors) {
            return $errors->first('email') === 'メールアドレスの形式で入力してください';
        });

        $response = $this->from('/register')->post('/register', [
            'name' => 'Demo User',
            'email' => 'taken@example.test',
            'password' => 'valid-pass-123',
            'password_confirmation' => 'different-pass-123',
        ]);

        $response->assertSessionHas('errors', function ($errors) {
            return $errors->first('email') === 'このメールアドレスはすでに登録されています'
                && $errors->first('password') === 'パスワードが確認用と一致しません';
        });
    }

    public function test_login_authenticates_the_demo_user_and_rejects_invalid_credentials(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo User',
            'email' => 'demo@example.test',
            'password' => 'demo-pass-123',
        ]);

        $this->from('/login')->post('/login', [
            'email' => 'demo@example.test',
            'password' => 'wrong-pass-123',
        ])->assertSessionHasErrors([
            'email' => 'メールアドレスかパスワードが違います',
        ]);

        $this->post('/login', [
            'email' => 'demo@example.test',
            'password' => 'demo-pass-123',
        ])->assertRedirect('/entries');

        $this->assertAuthenticatedAs($user);
    }

    public function test_login_displays_the_specified_validation_messages(): void
    {
        $response = $this->from('/login')->post('/login', [
            'email' => '',
            'password' => '',
        ]);

        $response->assertSessionHas('errors', function ($errors) {
            return $errors->first('email') === 'メールアドレスを入力してください'
                && $errors->first('password') === 'パスワードは8文字以上で入力してください';
        });

        $response = $this->from('/login')->post('/login', [
            'email' => 'not-an-email',
            'password' => 'valid-pass-123',
        ]);

        $response->assertSessionHasErrors([
            'email' => 'メールアドレスの形式で入力してください',
        ]);
    }

    public function test_timetable_route_is_not_restricted_by_authentication(): void
    {
        $route = app('router')->getRoutes()->match(Request::create('/timetable', 'GET'));

        $this->assertNotContains('auth', $route->gatherMiddleware());
    }

    public function test_entry_and_course_routes_require_authentication_and_logout_clears_the_session(): void
    {
        $this->get('/entries')->assertRedirect('/login');
        $this->get('/entries/create')->assertRedirect('/login');
        $this->get('/courses')->assertRedirect('/login');
        $this->post('/entries')->assertRedirect('/login');
        $this->delete('/entries/1')->assertRedirect('/login');
        $this->post('/logout')->assertRedirect('/login');

        $user = User::factory()->create();
        $this->actingAs($user)->post('/logout')->assertRedirect('/login');

        $this->assertGuest();
        $this->get('/entries')->assertRedirect('/login');
    }
}
