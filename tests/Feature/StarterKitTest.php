<?php

namespace Tests\Feature;

use App\Models\User;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class StarterKitTest extends TestCase
{
    public function test_home_page_renders_in_persian_rtl(): void
    {
        app()->setLocale('fa');

        $this->get('/')
            ->assertOk()
            ->assertSee('dir="rtl"', false)
            ->assertSee('lang="fa"', false)
            ->assertSee('مستندات تعاملی API');
    }

    public function test_persian_translations_are_loaded(): void
    {
        app()->setLocale('fa');

        $this->assertSame(
            'اطلاعات ورود واردشده با سوابق ما مطابقت ندارد.',
            __('auth.failed'),
        );

        $this->assertSame(
            'وارد کردن فیلد ایمیل الزامی است.',
            __('validation.required', ['attribute' => __('validation.attributes.email')]),
        );
    }

    public function test_api_v1_health_endpoint_returns_ok(): void
    {
        $this->getJson('/api/v1/health')
            ->assertOk()
            ->assertJsonStructure([
                'status',
                'app',
                'timestamp',
            ])
            ->assertJsonPath('status', 'ok');
    }

    public function test_api_v1_user_requires_authentication(): void
    {
        $this->getJson('/api/v1/user')
            ->assertUnauthorized();
    }

    public function test_api_v1_user_returns_authenticated_user(): void
    {
        $user = User::factory()->make([
            'name' => 'کاربر تست',
            'email' => 'test@example.com',
        ]);

        Sanctum::actingAs($user);

        $this->getJson('/api/v1/user')
            ->assertOk()
            ->assertJsonPath('email', 'test@example.com');
    }
}
