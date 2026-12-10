@if (!empty($contact?->company_image_url))
    <!--==============================
    Company Building Photo Area
    ==============================-->
    <section class="space-bottom overflow-hidden">
        <div class="container">
            <div class="company-building-showcase">
                <img src="{{ $contact->company_image_url }}" alt="PT. Sukses Analitika Instrumen - Admiral Instrument" loading="lazy">
            </div>
        </div>
    </section>
@endif
