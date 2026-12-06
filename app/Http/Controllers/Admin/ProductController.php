<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\AdminHelpers;
use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Stall;
use App\Support\ImageUploader;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    use AdminHelpers;

    public function index(Request $request): View
    {
        $products = Product::with(['stall', 'category'])
            ->when($request->query('q'), fn ($q, $term) => $q->where('name', 'like', "%{$term}%"))
            ->when($request->query('kategori'), fn ($q, $id) => $q->where('category_id', $id))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'search' => $request->query('q'),
            'activeCategory' => $request->query('kategori'),
        ]);
    }

    public function create(): View
    {
        return view('admin.products.form', $this->formData(new Product(['unit' => 'pcs', 'stock' => 0])));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $data['slug'] = $this->uniqueSlug(Product::class, $data['name']);
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image'] = $request->hasFile('image')
            ? ImageUploader::store($request->file('image'), 'products', 1600)
            : null;

        Product::create($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit(Product $product): View
    {
        return view('admin.products.form', $this->formData($product));
    }

    public function update(Request $request, Product $product): RedirectResponse
    {
        $data = $this->validated($request);
        $data['is_featured'] = $request->boolean('is_featured');
        unset($data['image']); // jangan sampai input file kosong menghapus gambar lama

        if ($request->hasFile('image')) {
            $this->deleteImage($product);
            $data['image'] = ImageUploader::store($request->file('image'), 'products', 1600);
        } elseif ($request->boolean('remove_image')) {
            $this->deleteImage($product);
            $data['image'] = null;
        }

        // slug sengaja tidak diubah supaya tautan lama tetap jalan
        $product->update($data);

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Request $request, Product $product): RedirectResponse
    {
        $this->deleteImage($product);
        $product->delete();

        // Dihapus dari web utama: kembali ke halaman sebelumnya (kecuali halaman produk itu sendiri)
        if ($request->boolean('from_site')) {
            $previous = url()->previous();
            $target = str_contains($previous, '/produk/'.$product->slug) ? route('products.index') : $previous;

            return redirect($target)->with('success', 'Produk berhasil dihapus.');
        }

        return redirect()->route('admin.produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function formData(Product $product): array
    {
        return [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
            'stalls' => Stall::orderBy('name')->get(),
        ];
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'stall_id' => ['required', 'exists:stalls,id'],
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:2000'],
            'price' => ['required', 'integer', 'min:0', 'max:100000000'],
            'unit' => ['required', 'string', 'max:30'],
            'stock' => ['required', 'integer', 'min:0', 'max:1000000'],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:8192'],
        ], $this->validationMessages(), $this->validationAttributes());
    }

    private function deleteImage(Product $product): void
    {
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }
    }
}
