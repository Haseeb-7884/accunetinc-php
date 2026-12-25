<?php

namespace App\Http\Requests\Dashboard;

use App\Models\Product;
use App\Models\Vendor;
use App\Services\Cloudinary;
use Closure;
use Illuminate\Support\Arr;
use Illuminate\Validation\Rule;

/** The product form, in both dashboards. */
class ProductRequest extends DashboardRequest
{
    /** Option headings without any value yet, and empty picture places, are left out. */
    protected function prepareForValidation(): void
    {
        $this->merge([
            'options' => array_values(array_filter((array) $this->input('options'), fn (mixed $o) => is_array($o) && ! empty($o['values']))),
            'pictures' => array_filter((array) $this->input('pictures'), fn (mixed $p) => is_array($p) && ! empty($p['url'])),
        ]);
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'min:3', 'max:140'],
            'destination_url' => ['required', 'string', 'max:600', 'url:http,https'],
            'price' => ['nullable', 'numeric', 'min:0', 'max:9999999'],
            'currency' => ['required', Rule::in(Product::CURRENCIES)],
            'category' => ['nullable', Rule::in(Vendor::CATEGORIES)],
            'description' => ['nullable', 'string', 'max:2000'],
            'pictures' => ['array', 'max:3'],
            'pictures.0' => ['required'],
            'pictures.*.url' => ['required', 'string', 'max:500', fn (string $attribute, mixed $url, Closure $fail) => Cloudinary::isImage($url) ?: $fail('Upload this picture again.')],
            'pictures.*.id' => ['nullable', 'string', 'max:255'],
            'options' => ['array', 'max:6'],
            'options.*.name' => ['required', 'string', 'max:30'],
            'options.*.type' => ['required', Rule::in(['text', 'color'])],
            'options.*.values' => ['required', 'array', 'max:20'],
            'options.*.values.*' => ['required', 'string', 'max:40', $this->colorRule(...)],
        ];
    }

    /** @return array<string, mixed> the values as the products table stores them */
    public function product(): array
    {
        $data = $this->safe(['title', 'destination_url', 'price', 'currency', 'category', 'description']);
        $pictures = $this->validated('pictures');

        return [
            ...$data,
            'image_url' => $pictures[0]['url'],
            'image_public_id' => $pictures[0]['id'] ?? null,
            'gallery' => array_values(Arr::except($pictures, 0)),
            'options' => $this->validated('options'),
        ];
    }

    protected function fieldMessages(): array
    {
        return [
            'title' => 'Enter a product name.',
            'title.max' => 'Please use a shorter name.',
            'destination_url' => 'Enter the full product page link, starting with https://',
            'price' => 'Enter a valid price.',
            'pictures.0.required' => 'Upload a main image.',
            'options' => 'Please check the product options.',
            'options.*.values.*' => 'Please check the product options.',
        ];
    }

    /** Colours are written into the page's styles, so they must really be colours. */
    private function colorRule(string $attribute, mixed $value, Closure $fail): void
    {
        $index = explode('.', $attribute)[1];
        if ($this->input("options.{$index}.type") === 'color' && ! preg_match('/^#[0-9a-f]{6}$/i', (string) $value)) {
            $fail('Please check the colours.');
        }
    }
}
