<?php

namespace Tests\Feature;

use App\Models\ContactSetting;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Tests\TestCase;

class ContactSettingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();
        ContactSetting::clearCache();
    }

    protected function tearDown(): void
    {
        ContactSetting::clearCache();
        parent::tearDown();
    }

    public function test_cms_login_page_renders_successfully(): void
    {
        $response = $this->get('/cms/login');
        $response->assertOk();
        $response->assertSee('Selamat datang kembali');
    }

    public function test_authenticated_user_can_view_cms_settings_page(): void
    {
        $user = User::create([
            'name' => 'Settings Viewer',
            'nip' => '9998',
            'username' => 'settingsviewer_test',
            'email' => 'settingsviewer_test@example.com',
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get('/cms/settings')
            ->assertOk()
            ->assertSee('Pengaturan');
    }

    public function test_unauthenticated_user_cannot_access_cms_contact_settings(): void
    {
        $response = $this->get('/cms/contact-settings');
        $response->assertRedirect('/cms/login');
    }

    public function test_authorized_user_can_view_and_update_contact_settings_and_front_view_reflects_changes(): void
    {
        $viewPerm = Permission::firstOrCreate(['name' => 'contact-setting-view']);
        $editPerm = Permission::firstOrCreate(['name' => 'contact-setting-edit']);

        $user = User::create([
            'name' => 'Contact Admin',
            'nip' => '9999',
            'username' => 'contactadmin_test',
            'email' => 'contactadmin_test@example.com',
            'password' => Hash::make('password123'),
        ]);
        $user->givePermissionTo([$viewPerm, $editPerm]);

        $this->actingAs($user)
            ->get('/cms/contact-settings')
            ->assertOk()
            ->assertSee('Pengaturan Kontak');

        $payload = [
            'address' => 'Jl. Industri Raya No. 99, Jakarta Timur, Indonesia',
            'short_address' => 'Jakarta Timur, Indonesia',
            'phone' => '+62 21-9999-8888',
            'email' => 'hello@admiralinstrument.com',
            'whatsapp_number' => '0812-3456-7890',
            'whatsapp_message' => 'Halo saya mau tanya produk',
            'working_hours_weekday' => 'Monday - Friday: 9:00 - 18:00',
            'working_hours_weekend' => 'Saturday - Sunday: Closed',
            'maps_url' => 'https://maps.google.com/?q=Jakarta',
            'maps_embed_url' => '<iframe src="https://www.google.com/maps/embed?pb=test123" width="600" height="450"></iframe>',
            'facebook_url' => 'https://www.facebook.com/admiral',
            'twitter_url' => 'https://www.twitter.com/admiral',
            'linkedin_url' => 'https://www.linkedin.com/company/admiral',
            'instagram_url' => 'https://www.instagram.com/admiral',
        ];

        $this->actingAs($user)
            ->put('/cms/contact-settings', $payload)
            ->assertRedirect('/cms/contact-settings')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('contact_settings', [
            'address' => 'Jl. Industri Raya No. 99, Jakarta Timur, Indonesia',
            'short_address' => 'Jakarta Timur, Indonesia',
            'phone' => '+62 21-9999-8888',
            'email' => 'hello@admiralinstrument.com',
            'whatsapp_number' => '6281234567890',
            'maps_embed_url' => 'https://www.google.com/maps/embed?pb=test123',
        ]);

        // Verify front-view home page dynamically renders navbar, footer, and floating WA
        $homeResponse = $this->get('/');
        $homeResponse->assertOk();
        $homeResponse->assertSee('Jl. Industri Raya No. 99, Jakarta Timur, Indonesia');
        $homeResponse->assertSee('Jakarta Timur, Indonesia');
        $homeResponse->assertSee('+62 21-9999-8888');
        $homeResponse->assertSee('hello@admiralinstrument.com');
        $homeResponse->assertSee('https://api.whatsapp.com/send?phone=6281234567890', false);
        $homeResponse->assertSee('https://www.instagram.com/admiral', false);

        // Verify front-view contact-us page dynamically renders updated contact info & map embed
        $contactResponse = $this->get('/contact-us');
        $contactResponse->assertOk();
        $contactResponse->assertSee('Jl. Industri Raya No. 99, Jakarta Timur, Indonesia');
        $contactResponse->assertSee('hello@admiralinstrument.com');
        $contactResponse->assertSee('+62 21-9999-8888');
        $contactResponse->assertSee('Monday - Friday: 9:00 - 18:00');
        $contactResponse->assertSee('https://www.google.com/maps/embed?pb=test123', false);
        $contactResponse->assertSee('https://maps.google.com/?q=Jakarta', false);
    }

    public function test_authorized_user_can_upload_and_remove_company_building_image(): void
    {
        $viewPerm = Permission::firstOrCreate(['name' => 'contact-setting-view']);
        $editPerm = Permission::firstOrCreate(['name' => 'contact-setting-edit']);

        $user = User::create([
            'name' => 'Company Image Admin',
            'nip' => '9997',
            'username' => 'companyimg_test',
            'email' => 'companyimg_test@example.com',
            'password' => Hash::make('password123'),
        ]);
        $user->givePermissionTo([$viewPerm, $editPerm]);

        $uploadedFilePath = null;

        try {
            $image = UploadedFile::fake()->image('building.jpg', 1200, 675);

            $basePayload = [
                'address' => 'Jl. Industri Raya No. 99, Jakarta Timur',
                'short_address' => 'Jakarta Timur',
                'phone' => '+62 21-9999-8888',
                'email' => 'hello@admiralinstrument.com',
                'whatsapp_number' => '6281234567890',
                'company_image' => $image,
            ];

            $this->actingAs($user)
                ->put('/cms/contact-settings', $basePayload)
                ->assertRedirect('/cms/contact-settings')
                ->assertSessionHas('success');

            $setting = ContactSetting::first();
            $this->assertNotNull($setting->company_image);

            $uploadedFilePath = public_path('assets/img/company/' . $setting->company_image);
            $this->assertTrue(File::exists($uploadedFilePath));

            $expectedUrl = asset('assets/img/company/' . $setting->company_image);

            $this->get('/about-us')
                ->assertOk()
                ->assertSee('company-building-showcase')
                ->assertSee($expectedUrl, false);

            $this->get('/contact-us')
                ->assertOk()
                ->assertSee('company-building-showcase')
                ->assertSee($expectedUrl, false);

            // Remove company image
            $this->actingAs($user)
                ->put('/cms/contact-settings', [
                    'address' => 'Jl. Industri Raya No. 99, Jakarta Timur',
                    'short_address' => 'Jakarta Timur',
                    'phone' => '+62 21-9999-8888',
                    'email' => 'hello@admiralinstrument.com',
                    'whatsapp_number' => '6281234567890',
                    'remove_company_image' => '1',
                ])
                ->assertRedirect('/cms/contact-settings')
                ->assertSessionHas('success');

            $setting->refresh();
            $this->assertNull($setting->company_image);
            $this->assertFalse(File::exists($uploadedFilePath));

            $this->get('/about-us')
                ->assertOk()
                ->assertDontSee('<div class="company-building-showcase">', false)
                ->assertDontSee($expectedUrl, false);

            $this->get('/contact-us')
                ->assertOk()
                ->assertDontSee('<div class="company-building-showcase">', false)
                ->assertDontSee($expectedUrl, false);
        } finally {
            if ($uploadedFilePath && File::exists($uploadedFilePath)) {
                File::delete($uploadedFilePath);
            }
        }
    }
}
