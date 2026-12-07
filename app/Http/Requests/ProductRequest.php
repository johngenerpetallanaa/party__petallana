<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/**
 * One validation class for both Create (POST) and Update (PUT).
 * The image is required when creating, optional when editing.
 */
class ProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $imageRule = $this->isMethod('post') ? 'required' : 'nullable';

        return [
            'name'        => ['required', 'string', 'max:255'],
            'category_id' => ['required', 'exists:categories,id'],
            'price'       => ['required', 'numeric', 'min:0', 'max:999999'],
            'sale_price'  => ['nullable', 'numeric', 'min:0', 'lt:price'],
            'stock'       => ['required', 'integer', 'min:0'],
            'color'       => ['nullable', 'string', 'max:60'],
            'pack_size'   => ['nullable', 'integer', 'min:1', 'max:10000'],
            'occasions'   => ['nullable', 'array'],
            'occasions.*' => ['string', Rule::in(array_keys(Product::OCCASIONS))],
            'description' => ['required', 'string', 'max:5000'],
            'image'       => [$imageRule, 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ];
    }

    public function messages(): array
    {
        return [
            'image.required'       => 'Please upload a photo of the product.',
            'image.mimes'          => 'The photo must be a JPG, JPEG, PNG or WEBP file.',
            'sale_price.lt'        => 'The sale price must be lower than the regular price.',
            'category_id.required' => 'Please choose a category.',
        ];
    }

    public function attributes(): array
    {
        return ['category_id' => 'category', 'pack_size' => 'pieces per pack'];
    }

    /** Validated data ready to save (the image is handled in the controller). */
    public function productData(): array
    {
        $data      = $this->safe()->except(['image', 'occasions']);
        $occasions = array_values(array_intersect(array_keys(Product::OCCASIONS), $this->input('occasions', [])));

        $data['occasions'] = $occasions ? ',' . implode(',', $occasions) . ',' : null;

        return $data;
    }
}
