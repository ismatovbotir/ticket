<?php

namespace App\Http\Requests\Api;

use Illuminate\Foundation\Http\FormRequest;

class LocalItemsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * The request body is a bare JSON array (not wrapped in an object), so it's
     * wrapped under a synthetic "items" key here purely for validation purposes.
     */
    public function validationData(): array
    {
        return ['items' => $this->all()];
    }

    public function rules(): array
    {
        return [
            'items' => ['required', 'array', 'min:1', 'max:500'],
            'items.*.id' => ['required'],
            'items.*.mark' => ['required', 'string'],
            'items.*.name' => ['required', 'string'],
            'items.*.group' => ['nullable', 'array'],
            'items.*.group.id' => ['required_with:items.*.group'],
            'items.*.group.name' => ['required_with:items.*.group', 'string'],
            'items.*.barcode' => ['nullable', 'array'],
            'items.*.barcode.*' => ['string'],
            'items.*.qty' => ['nullable', 'array'],
            'items.*.qty.*.shop.id' => ['required', 'integer'],
            'items.*.qty.*.shop.name' => ['nullable', 'string'],
            'items.*.qty.*.value' => ['required', 'numeric'],
            'items.*.price' => ['nullable', 'array'],
            'items.*.price.*.price.id' => ['nullable'],
            'items.*.price.*.price.name' => ['nullable', 'string'],
            'items.*.price.*.value' => ['nullable', 'numeric'],
            'items.*.order' => ['nullable', 'array'],
            'items.*.order.*.shop.id' => ['required', 'integer'],
            'items.*.order.*.shop.name' => ['nullable', 'string'],
            'items.*.order.*.min' => ['nullable', 'numeric'],
            'items.*.order.*.max' => ['nullable', 'numeric'],
            'items.*.class_code' => ['nullable', 'string'],
            'items.*.package_code' => ['nullable'],
        ];
    }
}
