<?php

namespace App\Validator;

use Illuminate\Support\Facades\Validator;

class PurchaseValidator
{
    public static function validate($request)
    {
        $rules = [
            'supplier_id' => ['required', 'exists:suppliers,id'],
            'purchase_no' => ['required', 'max:50'],
            'purchase_date' => ['required', 'date'],
            'paid_amount' => ['nullable', 'numeric'],
            'sort_order' => ['nullable', 'integer'],

            // 🔥 IMPORTANT FIX
            'products' => ['required', 'array', 'min:1'],
            'products.*.product_id' => ['required', 'exists:products,id'],
            'products.*.quantity' => ['required', 'numeric', 'min:1'],
            'products.*.purchase_price' => ['required', 'numeric', 'min:0'],
        ];

        $messages = [
            'required' => ':attribute is required',
            'exists' => 'Selected :attribute is invalid',
            'date' => ':attribute must be a valid date',
            'numeric' => ':attribute must be numeric',
            'integer' => ':attribute must be an integer',
            'array' => ':attribute must be a valid list',
            'min' => ':attribute must have at least one item',
        ];

        $attributes = [
            'supplier_id' => 'Supplier',
            'purchase_no' => 'Purchase No',
            'purchase_date' => 'Purchase Date',
            'paid_amount' => 'Paid Amount',
            'sort_order' => 'Sort Order',
            'products' => 'Products',
            'products.*.product_id' => 'Product',
            'products.*.quantity' => 'Quantity',
            'products.*.purchase_price' => 'Purchase Price',
        ];

        return Validator::make($request, $rules, $messages, $attributes);
    }
}