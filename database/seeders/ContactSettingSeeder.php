<?php

namespace Database\Seeders;

use App\Models\ContactSetting;
use Illuminate\Database\Seeder;

class ContactSettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        ContactSetting::firstOrCreate(
            ['id' => 1],
            [
                'address' => 'PT. Sukses Analitika Instrumen, Kavling pesona lembah Cidahu No.1 Blok A, Tanimulya, Ngamprah, Bandung Barat, Jawa Barat, Indonesia.',
                'short_address' => 'Jawa Barat, Indonesia',
                'phone' => '+62 21-8434-6917',
                'email' => 'sales@admiralinstrument.com',
                'whatsapp_number' => '6285715919303',
                'whatsapp_message' => '',
                'working_hours_weekday' => 'Monday - Saturday: 8:00 - 17:00',
                'working_hours_weekend' => 'Sunday: Closed',
                'maps_url' => 'https://www.google.com/maps',
                'maps_embed_url' => 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.2960359121507!2d107.53117861775064!3d-6.855076183553069!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e5cebeffcb81%3A0x9b44baef5f7cec7f!2sPesona%20Lembah%20Cidahu%20No.1!5e0!3m2!1sid!2sid!4v1746814869987!5m2!1sid!2sid',
                'facebook_url' => 'https://www.facebook.com/',
                'twitter_url' => 'https://www.twitter.com/',
                'linkedin_url' => 'https://www.linkedin.com/',
                'instagram_url' => null,
            ]
        );

        ContactSetting::clearCache();
    }
}
