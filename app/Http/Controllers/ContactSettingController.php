<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateContactSettingRequest;
use App\Models\ContactSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\View\View;

class ContactSettingController extends Controller
{
    /**
     * Instantiate a new ContactSettingController instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:contact-setting-view', ['only' => ['index']]);
        $this->middleware('permission:contact-setting-edit', ['only' => ['update']]);
    }

    /**
     * Display the singleton contact settings form.
     */
    public function index(): View
    {
        $contact = ContactSetting::first() ?? ContactSetting::create(ContactSetting::defaults());

        return view('cms.contact-settings.index', [
            'page_title' => 'Pengaturan Kontak',
            'sub_title' => 'Kelola informasi alamat, telepon, email, WhatsApp, peta, dan media sosial yang tampil di website.',
            'contact' => $contact,
        ]);
    }

    /**
     * Update the singleton contact settings record and clear cached view data.
     */
    public function update(UpdateContactSettingRequest $request): RedirectResponse
    {
        DB::beginTransaction();
        try {
            $contact = ContactSetting::first();
            $data = collect($request->validated())
                ->except(['company_image', 'remove_company_image'])
                ->toArray();

            $destinationPath = public_path('assets/img/company');

            if ($request->hasFile('company_image')) {
                File::ensureDirectoryExists($destinationPath);

                if ($contact && $contact->company_image) {
                    $oldPath = $destinationPath . DIRECTORY_SEPARATOR . $contact->company_image;
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }

                $file = $request->file('company_image');
                $name = uniqid('img_company_') . '.' . $file->getClientOriginalExtension();
                $file->move($destinationPath, $name);
                $data['company_image'] = $name;
            } elseif ($request->boolean('remove_company_image')) {
                if ($contact && $contact->company_image) {
                    $oldPath = $destinationPath . DIRECTORY_SEPARATOR . $contact->company_image;
                    if (File::exists($oldPath)) {
                        File::delete($oldPath);
                    }
                }
                $data['company_image'] = null;
            }

            if ($contact) {
                $contact->update($data);
            } else {
                ContactSetting::create($data);
            }

            DB::commit();
            ContactSetting::clearCache();

            return redirect()->route('cms.contact-settings.index')
                ->withSuccess('Pengaturan kontak berhasil diperbarui.');
        } catch (\Exception $e) {
            DB::rollBack();

            return redirect()->back()
                ->withInput()
                ->withErrors('Gagal memperbarui pengaturan kontak. Kesalahan: ' . $e->getMessage());
        }
    }
}
