<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Stall;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StallController extends Controller
{
    use AdminHelpers;

    public function index(): View
    {
        return view('admin.stalls.index', [
            'stalls' => Stall::withCount('products')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('admin.stalls.form', ['stall' => new Stall()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        unset($data['photo']);
        if ($request->hasFile('photo')) {
            $data['photo'] = ImageUploader::store($request->file('photo'), 'stalls', 900);
        }

        Stall::create($data + ['slug' => $this->uniqueSlug(Stall::class, $data['name'])]);

        return redirect()->route('admin.lapak.index')->with('success', 'Lapak berhasil ditambahkan.');
    }

    public function edit(Stall $stall): View
    {
        return view('admin.stalls.form', compact('stall'));
    }

    public function update(Request $request, Stall $stall): RedirectResponse
    {
        $data = $this->validated($request, $stall->id);
        unset($data['photo']); // input file kosong tidak boleh menghapus foto lama

        if ($request->hasFile('photo')) {
            $this->deletePhoto($stall);
            $data['photo'] = ImageUploader::store($request->file('photo'), 'stalls', 900);
        } elseif ($request->boolean('remove_photo')) {
            $this->deletePhoto($stall);
            $data['photo'] = null;
        }

        $stall->update($data);

        return redirect()->route('admin.lapak.index')->with('success', 'Lapak berhasil diperbarui.');
    }

    public function destroy(Stall $stall): RedirectResponse
    {
        if ($stall->products()->exists()) {
            return back()->with('error', 'Lapak tidak bisa dihapus karena masih punya produk. Pindahkan atau hapus produknya dulu.');
        }

        $this->deletePhoto($stall);
        $stall->delete();

        return redirect()->route('admin.lapak.index')->with('success', 'Lapak berhasil dihapus.');
    }

    private function validated(Request $request, ?int $ignoreId = null): array
    {
        // Rapikan nomor WA: buang spasi/tanda, ubah awalan 0 atau +62 jadi 62
        if ($request->filled('whatsapp')) {
            $wa = preg_replace('/\D+/', '', $request->input('whatsapp'));
            if (str_starts_with($wa, '0')) {
                $wa = '62'.substr($wa, 1);
            }
            $request->merge(['whatsapp' => $wa]);
        }

        return $request->validate([
            'name' => ['required', 'string', 'max:120', Rule::unique('stalls', 'name')->ignore($ignoreId)],
            'owner' => ['required', 'string', 'max:120'],
            'village' => ['nullable', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'whatsapp' => ['nullable', 'regex:/^62\d{8,13}$/'],
            'region' => ['nullable', 'string', 'max:60'],
            'story' => ['nullable', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], $this->validationMessages() + [
            'whatsapp.regex' => 'Nomor WhatsApp harus diawali 62 atau 0, contoh 081234567890.',
        ], $this->validationAttributes());
    }

    private function deletePhoto(Stall $stall): void
    {
        if ($stall->photo) {
            Storage::disk('public')->delete($stall->photo);
        }
    }
}
