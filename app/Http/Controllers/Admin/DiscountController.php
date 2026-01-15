<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Discount;
use App\Models\Product;

class DiscountController extends Controller
{
    public function index()
    {
        $discounts = Discount::latest()->get();
        return view('admin.discounts.index', compact('discounts'));
    }

    public function show(Discount $discount)
    {
        return view('admin.discounts.show', compact('discount'));
    }
    
    public function preview(Discount $discount)
{
    $products = $discount->products()->latest()->get();

    return view('discounts.show', [
        'discount' => $discount,
        'products' => $products,
        'isAdminPreview' => true,
    ]);
}

    public function toggleStatus(Discount $discount)
{
    $discount->update([
        'status' => $discount->status === 'published'
            ? 'draft'
            : 'published'
    ]);

    return back()->with('success', 'Status promo berhasil diubah');
}

}
