<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SettingRequest;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class SettingController extends Controller
{
    /**
     * Show the form for editing institutional settings.
     */
    public function edit(): View
    {
        $keys = [
            'rector_quote',
            'rector_message',
            'vision',
            'mission',
            'contact_address',
            'contact_phone',
            'contact_email',
            'gallery_hours',
            'gallery_closed',
            'social_instagram',
            'social_youtube',
            'social_facebook',
        ];

        $settings = Setting::getValues($keys);

        $missions = json_decode($settings['mission'] ?? '[]', true);
        if (! is_array($missions)) {
            $missions = [];
        }

        return view('admin.settings.edit', [
            'settings' => $settings,
            'missions' => $missions,
        ]);
    }

    /**
     * Update institutional settings.
     */
    public function update(SettingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        if (isset($data['mission'])) {
            $data['mission'] = json_encode(array_filter($data['mission'], fn ($m) => ! blank($m['title'])), JSON_UNESCAPED_UNICODE);
        } else {
            $data['mission'] = json_encode([], JSON_UNESCAPED_UNICODE);
        }

        foreach ($data as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value],
            );
        }

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan institusi berhasil diperbarui.');
    }
}
