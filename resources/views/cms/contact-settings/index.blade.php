@extends('cms.layouts.app')

@push('style_link')
@endpush

@push('styles')
<style>
    .contact-settings-form .form-control {
        color: #000000 !important;
    }

    .contact-settings-form .form-control::placeholder {
        color: #9ca3af !important;
        opacity: 1 !important;
    }

    [data-bs-theme="dark"] .contact-settings-form .form-control {
        color: #f8fafc !important;
    }

    [data-bs-theme="dark"] .contact-settings-form .form-control::placeholder {
        color: #6b7280 !important;
        opacity: 1 !important;
    }
</style>
@endpush

@section('content')
<div class="nxl-content">
    <div class="main-content">
        <form action="{{ route('cms.contact-settings.update') }}" class="row needs-validation contact-settings-form" method="POST" enctype="multipart/form-data" novalidate>
            @csrf
            @method('PUT')

            {{-- Header --}}
            <div class="col-12">
                <div class="card mb-2 br-15">
                    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center p-3 gap-3">
                        <div class="d-flex gap-3 align-items-center">
                            <a href="{{ route('cms.dashboard') }}" class="btn shadow-lg fs-20 text-dark rounded-3 d-flex align-items-center justify-content-center" style="width: 45px; height: 45px; border: 1px solid #eeeeee;">
                                <iconify-icon icon="solar:arrow-left-broken"></iconify-icon>
                            </a>
                            <div>
                                <h3 class="mb-0 fw-bold text-capitalize">{{ $page_title }}</h3>
                                <p class="text-muted mb-0">{{ $sub_title }}</p>
                            </div>
                        </div>
                        @can('contact-setting-edit')
                            <button type="submit" class="btn btn-md btn-light-brand btn-success">
                                <iconify-icon icon="solar:diskette-broken" class="align-middle me-1"></iconify-icon>
                                Simpan Perubahan
                            </button>
                        @endcan
                    </div>
                </div>
            </div>

            <div class="row">
                {{-- Kolom Kiri: Kontak Utama & Alamat --}}
                <div class="col-12 col-lg-7">
                    {{-- Informasi Kontak Utama --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Informasi Kontak Utama</h5>
                            <p class="text-muted">Data ini tampil di Header, Footer, Tombol WhatsApp Mengambang, dan halaman Contact Us.</p>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="phone" class="form-label fw-semibold">Phone Number <span class="text-danger">*</span></label>
                                    <input type="text" id="phone" name="phone"
                                        class="form-control @error('phone') is-invalid @enderror"
                                        placeholder="+62 21-8434-6917"
                                        value="{{ old('phone', $contact->phone) }}" required>
                                    @error('phone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="email" class="form-label fw-semibold">Email Address <span class="text-danger">*</span></label>
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        placeholder="sales@admiralinstrument.com"
                                        value="{{ old('email', $contact->email) }}" required>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="whatsapp_number" class="form-label fw-semibold">WhatsApp Number <span class="text-danger">*</span></label>
                                    <input type="text" id="whatsapp_number" name="whatsapp_number"
                                        class="form-control @error('whatsapp_number') is-invalid @enderror"
                                        placeholder="6285715919303 atau 085715919303"
                                        value="{{ old('whatsapp_number', $contact->whatsapp_number) }}" required>
                                    <small class="text-muted">Bisa input format <code>08...</code> atau <code>62...</code>, otomatis dinormalisasi ke format internasional.</small>
                                    @error('whatsapp_number')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label for="whatsapp_message" class="form-label fw-semibold">Pesan Default WhatsApp</label>
                                    <input type="text" id="whatsapp_message" name="whatsapp_message"
                                        class="form-control @error('whatsapp_message') is-invalid @enderror"
                                        placeholder="Halo Admiral Instrument, saya ingin konsultasi..."
                                        value="{{ old('whatsapp_message', $contact->whatsapp_message) }}">
                                    <small class="text-muted">Opsional. Teks otomatis saat pengunjung klik tombol WhatsApp.</small>
                                    @error('whatsapp_message')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Alamat & Lokasi --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Alamat &amp; Lokasi</h5>
                            <p class="text-muted">Atur alamat singkat untuk header navigasi dan alamat lengkap untuk footer serta halaman Contact Us.</p>

                            <div class="mb-3">
                                <label for="short_address" class="form-label fw-semibold">Alamat Singkat (Header / Navbar)</label>
                                <input type="text" id="short_address" name="short_address"
                                    class="form-control @error('short_address') is-invalid @enderror"
                                    placeholder="Jawa Barat, Indonesia"
                                    value="{{ old('short_address', $contact->short_address) }}">
                                <small class="text-muted">Jika dikosongkan, navbar akan menampilkan alamat lengkap.</small>
                                @error('short_address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="address" class="form-label fw-semibold">Address Location (Alamat Lengkap) <span class="text-danger">*</span></label>
                                <textarea id="address" name="address" rows="3"
                                    class="form-control @error('address') is-invalid @enderror"
                                    placeholder="Masukkan alamat lengkap perusahaan..." required>{{ old('address', $contact->address) }}</textarea>
                                @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="maps_url" class="form-label fw-semibold">Link Google Maps</label>
                                <input type="url" id="maps_url" name="maps_url"
                                    class="form-control @error('maps_url') is-invalid @enderror"
                                    placeholder="https://maps.google.com/..."
                                    value="{{ old('maps_url', $contact->maps_url) }}">
                                <small class="text-muted">Tautan yang dibuka saat pengunjung mengklik alamat di halaman Contact Us.</small>
                                @error('maps_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label for="maps_embed_url" class="form-label fw-semibold">Embed Google Maps URL</label>
                                <textarea id="maps_embed_url" name="maps_embed_url" rows="3"
                                    class="form-control @error('maps_embed_url') is-invalid @enderror"
                                    placeholder="https://www.google.com/maps/embed?pb=... atau paste kode <iframe> dari Google Maps">{{ old('maps_embed_url', $contact->maps_embed_url) }}</textarea>
                                <small class="text-muted">Bisa paste URL embed langsung atau seluruh tag <code>&lt;iframe ...&gt;</code> dari Google Maps (URL <code>src</code> otomatis diambil).</small>
                                @error('maps_embed_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Foto Gedung, Preview Peta, Jam Operasional, Media Sosial --}}
                <div class="col-12 col-lg-5">
                    {{-- Foto Gedung Perusahaan --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Foto Gedung Perusahaan</h5>
                            <p class="text-muted">Tampil sebagai section pure gambar gedung di halaman About Us &amp; Contact Us.</p>

                            <div class="mb-2">
                                <label for="company_image" class="form-label fw-semibold">Upload Foto Gedung</label>
                                <input id="company_image"
                                    class="filepond company-image-input @error('company_image') is-invalid @enderror"
                                    type="file"
                                    name="company_image"
                                    accept="image/*"
                                    data-image="{{ $contact->company_image_url ?? '' }}">
                                <small class="text-muted d-block mt-1">Rekomendasi rasio landscape (16:9), format JPG/PNG/WEBP, maks. 4MB.</small>
                                @error('company_image')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            @if ($contact->company_image)
                                <div class="form-check mt-2">
                                    <input class="form-check-input" type="checkbox" name="remove_company_image" value="1" id="remove_company_image">
                                    <label class="form-check-label text-danger" for="remove_company_image">
                                        Hapus foto gedung saat disimpan
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>

                    {{-- Live Preview Google Maps --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Preview Peta Lokasi</h5>
                            <p class="text-muted">Pratinjau peta yang tampil di halaman Contact Us.</p>

                            @php
                                $previewEmbedUrl = old('maps_embed_url', $contact->maps_embed_url);
                            @endphp
                            <div id="maps-preview-wrapper" class="rounded-3 overflow-hidden border bg-light" style="height: 220px;">
                                <iframe id="maps-preview-iframe"
                                    src="{{ $previewEmbedUrl }}"
                                    class="{{ $previewEmbedUrl ? '' : 'd-none' }}"
                                    style="width: 100%; height: 100%; border: 0;"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"></iframe>
                                <div id="maps-preview-empty"
                                    class="h-100 d-flex align-items-center justify-content-center text-muted text-center p-3 {{ $previewEmbedUrl ? 'd-none' : '' }}">
                                    <span>Belum ada URL Embed Google Maps.</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Jam Operasional --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Jam Operasional</h5>
                            <p class="text-muted">Tampil pada bagian Working Hours di halaman Contact Us.</p>

                            <div class="mb-3">
                                <label for="working_hours_weekday" class="form-label fw-semibold">Hari Kerja</label>
                                <input type="text" id="working_hours_weekday" name="working_hours_weekday"
                                    class="form-control @error('working_hours_weekday') is-invalid @enderror"
                                    placeholder="Monday - Saturday: 8:00 - 17:00"
                                    value="{{ old('working_hours_weekday', $contact->working_hours_weekday) }}">
                                @error('working_hours_weekday')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label for="working_hours_weekend" class="form-label fw-semibold">Akhir Pekan / Libur</label>
                                <input type="text" id="working_hours_weekend" name="working_hours_weekend"
                                    class="form-control @error('working_hours_weekend') is-invalid @enderror"
                                    placeholder="Sunday: Closed"
                                    value="{{ old('working_hours_weekend', $contact->working_hours_weekend) }}">
                                @error('working_hours_weekend')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Media Sosial --}}
                    <div class="card border-top-0 br-15 mt-2">
                        <div class="card-body">
                            <h5 class="card-title mb-1">Media Sosial</h5>
                            <p class="text-muted">Kosongkan field jika tidak ingin menampilkan ikon media sosial tersebut di footer.</p>

                            <div class="mb-3">
                                <label for="facebook_url" class="form-label fw-semibold">Facebook URL</label>
                                <input type="url" id="facebook_url" name="facebook_url"
                                    class="form-control @error('facebook_url') is-invalid @enderror"
                                    placeholder="https://www.facebook.com/..."
                                    value="{{ old('facebook_url', $contact->facebook_url) }}">
                                @error('facebook_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="twitter_url" class="form-label fw-semibold">Twitter / X URL</label>
                                <input type="url" id="twitter_url" name="twitter_url"
                                    class="form-control @error('twitter_url') is-invalid @enderror"
                                    placeholder="https://www.twitter.com/..."
                                    value="{{ old('twitter_url', $contact->twitter_url) }}">
                                @error('twitter_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="linkedin_url" class="form-label fw-semibold">LinkedIn URL</label>
                                <input type="url" id="linkedin_url" name="linkedin_url"
                                    class="form-control @error('linkedin_url') is-invalid @enderror"
                                    placeholder="https://www.linkedin.com/..."
                                    value="{{ old('linkedin_url', $contact->linkedin_url) }}">
                                @error('linkedin_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-0">
                                <label for="instagram_url" class="form-label fw-semibold">Instagram URL</label>
                                <input type="url" id="instagram_url" name="instagram_url"
                                    class="form-control @error('instagram_url') is-invalid @enderror"
                                    placeholder="https://www.instagram.com/..."
                                    value="{{ old('instagram_url', $contact->instagram_url) }}">
                                @error('instagram_url')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @can('contact-setting-edit')
                <div class="col-12 mt-3">
                    <div class="card br-15">
                        <div class="d-flex justify-content-end p-3">
                            <button type="submit" class="btn btn-md btn-light-brand btn-success">
                                <iconify-icon icon="solar:diskette-broken" class="align-middle me-1"></iconify-icon>
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            @endcan
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const companyImageInput = document.querySelector('.company-image-input');
        if (companyImageInput && typeof FilePond !== 'undefined') {
            FilePond.registerPlugin(FilePondPluginImagePreview, FilePondPluginFileValidateType);

            const pond = FilePond.create(companyImageInput, {
                allowMultiple: false,
                maxFiles: 1,
                acceptedFileTypes: ['image/*'],
                imagePreviewHeight: 160,
                allowImagePreview: true,
                storeAsFile: true,
            });

            const existingImageUrl = companyImageInput.dataset.image;
            if (existingImageUrl) {
                pond.addFile(existingImageUrl);
            }
        }

        const embedInput = document.getElementById('maps_embed_url');
        const iframe = document.getElementById('maps-preview-iframe');
        const emptyBox = document.getElementById('maps-preview-empty');

        if (!embedInput || !iframe || !emptyBox) return;

        embedInput.addEventListener('input', function () {
            let value = embedInput.value.trim();
            const match = value.match(/src=["']([^"']+)["']/i);
            if (match && match[1]) {
                value = match[1];
            }

            if (value.startsWith('https://') || value.startsWith('http://')) {
                iframe.src = value;
                iframe.classList.remove('d-none');
                emptyBox.classList.add('d-none');
            } else {
                iframe.removeAttribute('src');
                iframe.classList.add('d-none');
                emptyBox.classList.remove('d-none');
            }
        });
    });
</script>
@endpush
