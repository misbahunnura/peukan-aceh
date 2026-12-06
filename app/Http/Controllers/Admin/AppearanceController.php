<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/** Pengaturan tampilan beranda: foto hero. (Foto kategori diatur di menu Kategori.) */
class AppearanceController extends Controller
{
    use AdminHelpers;

    public function edit(): View
    {
        return view('admin.appearance', ['heroImage' => Setting::get('hero_image')]);
    }

    public function update(Request $request): RedirectResponse
    {
        $request->validate([
            'hero_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], $this->validationMessages(), ['hero_image' => 'Foto hero'] + $this->validationAttributes());

        $current = Setting::get('hero_image');

        if ($request->hasFile('hero_image')) {
            if ($current) {
                Storage::disk('public')->delete($current);
            }
            Setting::put('hero_image', ImageUploader::store($request->file('hero_image'), 'site', 2000));
        } elseif ($request->boolean('remove_hero')) {
            if ($current) {
                Storage::disk('public')->delete($current);
            }
            Setting::put('hero_image', null);
        }

        return back()->with('success', 'Tampilan beranda diperbarui.');
    }
}
