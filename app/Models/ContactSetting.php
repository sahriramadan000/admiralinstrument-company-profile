<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;

class ContactSetting extends Model
{
    use HasFactory;

    public const CACHE_KEY = 'contact_settings';

    protected $fillable = [
        'address',
        'company_image',
        'short_address',
        'phone',
        'email',
        'whatsapp_number',
        'whatsapp_message',
        'working_hours_weekday',
        'working_hours_weekend',
        'maps_url',
        'maps_embed_url',
        'facebook_url',
        'twitter_url',
        'linkedin_url',
        'instagram_url',
    ];

    /**
     * Default contact values matching the initial static front-view content.
     */
    public static function defaults(): array
    {
        return [
            'address' => 'PT. Sukses Analitika Instrumen, Kavling pesona lembah Cidahu No.1 Blok A, Tanimulya, Ngamprah, Bandung Barat, Jawa Barat, Indonesia.',
            'company_image' => null,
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
        ];
    }

    /**
     * Retrieve cached contact settings or fall back safely to defaults.
     */
    public static function getCached(): self
    {
        try {
            if (! Schema::hasTable('contact_settings')) {
                return new self(self::defaults());
            }

            return Cache::rememberForever(self::CACHE_KEY, function () {
                return self::first() ?? new self(self::defaults());
            });
        } catch (\Throwable $e) {
            return new self(self::defaults());
        }
    }

    /**
     * Clear the cached contact settings after an update.
     */
    public static function clearCache(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * Normalize Indonesian/international phone inputs into digits for WhatsApp API.
     */
    public static function normalizeWhatsapp(?string $number): string
    {
        $digits = preg_replace('/[^0-9]/', '', (string) $number) ?? '';
        if (str_starts_with($digits, '0')) {
            $digits = '62' . substr($digits, 1);
        }

        return $digits;
    }

    /**
     * Normalized phone string suitable for tel: links.
     */
    public function getPhoneHrefAttribute(): string
    {
        $raw = trim((string) $this->phone);
        $hasPlus = str_starts_with($raw, '+');
        $digits = preg_replace('/[^0-9]/', '', $raw) ?? '';

        return ($hasPlus ? '+' : '') . $digits;
    }

    /**
     * Full WhatsApp send URL.
     */
    public function getWhatsappUrlAttribute(): ?string
    {
        $number = self::normalizeWhatsapp($this->whatsapp_number);
        if ($number === '') {
            return null;
        }

        return 'https://api.whatsapp.com/send?phone=' . $number . '&text=' . rawurlencode((string) ($this->whatsapp_message ?? ''));
    }

    /**
     * Public URL for the company building photo.
     */
    public function getCompanyImageUrlAttribute(): ?string
    {
        return $this->company_image ? asset('assets/img/company/' . $this->company_image) : null;
    }

    /**
     * Human-readable WhatsApp number for display.
     */
    public function getWhatsappDisplayAttribute(): ?string
    {
        $number = self::normalizeWhatsapp($this->whatsapp_number);
        if ($number === '') {
            return null;
        }

        if (str_starts_with($number, '62') && strlen($number) >= 10) {
            $local = substr($number, 2);
            $part1 = substr($local, 0, 3);
            $part2 = substr($local, 3, 4);
            $part3 = substr($local, 7);

            return trim('+62 ' . $part1 . '-' . $part2 . ($part3 !== '' ? '-' . $part3 : ''));
        }

        return '+' . $number;
    }
}
