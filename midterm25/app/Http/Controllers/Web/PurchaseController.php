<?php
// app/Http/Controllers/Web/PurchaseController.php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Purchase;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PurchaseController extends Controller
{
    public function purchaseProduct(Request $request, $productId)
    {
        $request->validate([
            'quantity' => 'required|integer|min:1'
        ]);

        $product = Product::findOrFail($productId);
        $user = Auth::user();
        $quantity = (int)$request->quantity;
        $totalPrice = $product->price * $quantity;

        // Check stock availability
        if ($product->quantity < $quantity) {
            return back()->with('error', 'Insufficient stock available!');
        }

        // Check credit balance
        if ($user->credit < $totalPrice) {
            return back()->with('error', 'Insufficient Credit!');
        }

        DB::beginTransaction();

        try {
            // Update user credit
            $user->credit -= $totalPrice;
            $user->save();

            // Update product stock
            $product->quantity -= $quantity;
            $product->save();

            // Record purchase
            Purchase::create([
                'user_id' => $user->id,
                'product_id' => $product->id,
                'quantity' => $quantity,
                'total_price' => $totalPrice,
            ]);

            DB::commit();

            return redirect()->route('my_purchases')->with('success', 'Purchase successful!');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Purchase failed. Please try again.');
        }
    }

    public function myPurchases()
    {
        $purchases = Auth::user()->purchases()->with('product')->latest()->get();
        return view('purchases.my_purchases', compact('purchases'));
    }
}