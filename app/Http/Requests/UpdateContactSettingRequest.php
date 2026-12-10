<?php

namespace App\Http\Requests;

use App\Models\ContactSetting;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateContactSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Normalize WhatsApp number and extract iframe src URL before validation.
     */
    protected function prepareForValidation(): void
    {
        $merged = [];

        if ($this->has('whatsapp_number')) {
            $merged['whatsapp_number'] = ContactSetting::normalizeWhatsapp($this->input('whatsapp_number'));
        }

        if ($this->filled('maps_embed_url')) {
            $embed = trim((string) $this->input('maps_embed_url'));
            if (stripos($embed, '<iframe') !== false && preg_match('/src=["\']([^"\']+)["\']/i', $embed, $matches)) {
                $embed = html_entity_decode($matches[1], ENT_QUOTES, 'UTF-8');
            }
            $merged['maps_embed_url'] = $embed;
        }

        if ($merged !== []) {
            $this->merge($merged);
        }
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'address' => 'required|string|max:1000',
            'company_image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg,webp|max:4096',
            'remove_company_image' => 'nullable|boolean',
            'short_address' => 'nullable|string|max:150',
            'phone' => 'required|string|max:50',
            'email' => 'required|email|max:150',
            'whatsapp_number' => ['required', 'string', 'regex:/^[0-9]{8,20}$/'],
            'whatsapp_message' => 'nullable|string|max:500',
            'working_hours_weekday' => 'nullable|string|max:150',
            'working_hours_weekend' => 'nullable|string|max:150',
            'maps_url' => 'nullable|url|max:1000',
            'maps_embed_url' => 'nullable|url|max:2000',
            'facebook_url' => 'nullable|url|max:255',
            'twitter_url' => 'nullable|url|max:255',
            'linkedin_url' => 'nullable|url|max:255',
            'instagram_url' => 'nullable|url|max:255',
        ];
    }

    /**
     * Get custom error messages for validation.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'address.required' => 'Alamat lengkap wajib diisi.',
            'address.max' => 'Alamat lengkap maksimal 1000 karakter.',

            'company_image.image' => 'Foto gedung perusahaan harus berupa file gambar.',
            'company_image.mimes' => 'Foto gedung perusahaan harus bertipe jpeg, png, jpg, gif, svg, atau webp.',
            'company_image.max' => 'Ukuran foto gedung perusahaan maksimal 4MB.',

            'short_address.max' => 'Alamat singkat maksimal 150 karakter.',

            'phone.required' => 'Nomor telepon wajib diisi.',
            'phone.max' => 'Nomor telepon maksimal 50 karakter.',

            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.max' => 'Alamat email maksimal 150 karakter.',

            'whatsapp_number.required' => 'Nomor WhatsApp wajib diisi.',
            'whatsapp_number.regex' => 'Nomor WhatsApp harus berisi 8 hingga 20 digit angka yang valid.',

            'whatsapp_message.max' => 'Pesan default WhatsApp maksimal 500 karakter.',

            'working_hours_weekday.max' => 'Jam kerja hari kerja maksimal 150 karakter.',
            'working_hours_weekend.max' => 'Jam kerja akhir pekan maksimal 150 karakter.',

            'maps_url.url' => 'Link Google Maps harus berupa URL yang valid.',
            'maps_url.max' => 'Link Google Maps maksimal 1000 karakter.',

            'maps_embed_url.url' => 'URL Embed Google Maps tidak valid.',
            'maps_embed_url.max' => 'URL Embed Google Maps maksimal 2000 karakter.',

            'facebook_url.url' => 'URL Facebook harus berupa URL yang valid.',
            'twitter_url.url' => 'URL Twitter/X harus berupa URL yang valid.',
            'linkedin_url.url' => 'URL LinkedIn harus berupa URL yang valid.',
            'instagram_url.url' => 'URL Instagram harus berupa URL yang valid.',
        ];
    }
}
