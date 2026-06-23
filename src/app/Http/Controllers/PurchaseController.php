<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\Supplier;
use App\Models\Purchase;
use App\Models\purchase_detail;
use App\Models\Product;
use App\Validator\PurchaseValidator;

class PurchaseController extends Controller
{
    public function index()
    {
        $suppliers = Supplier::where('status_code', 1)
            ->orderBy('sort_order', 'asc')
            ->get();

        $products = Product::all();

        $results = Purchase::where('status_code', 1)
            ->orderBy('id', 'desc')
            ->paginate(10);

        return view('purchase', compact('suppliers', 'results', 'products'));
    }

   public function edit($id)
{
    $purchase = Purchase::with('details')->findOrFail($id);

    return response()->json([
        'purchase' => $purchase,
        'details' => $purchase->details
    ]);
}

 public function store(Request $request)
{
    DB::beginTransaction();

    try {

        // =============================
        // 1. Generate Purchase No
        // =============================
        $last = Purchase::orderBy('id', 'desc')->first();
        $nextId = $last ? $last->id + 1 : 1;

        $purchaseNo = 'PUR-' . str_pad($nextId, 5, '0', STR_PAD_LEFT);

        // =============================
        // 2. Create Purchase
        // =============================
        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->purchase_date = $request->purchase_date;
        $purchase->purchase_no = $purchaseNo;
        $purchase->paid_amount = $request->paid_amount ?? 0;
        $purchase->status_code = 1;
        $purchase->user_id = 1;
        $purchase->save();

        // =============================
        // 3. Products check
        // =============================
        $products = $request->products ?? [];

        if (empty($products)) {
            return response()->json([
                'status' => false,
                'msg' => 'No products found'
            ]);
        }

        // =============================
        // 4. Insert details
        // =============================
        $totalAmount = 0;

        foreach ($products as $item) {

            $qty = $item['quantity'] ?? 0;
            $price = $item['purchase_price'] ?? 0;

            $subtotal = $qty * $price;
            $totalAmount += $subtotal;

            Purchase_detail::create([
                'purchase_id' => $purchase->id,
                'product_id' => $item['product_id'],
                'quantity' => $qty,
                'purchase_price' => $price,
                'total_price' => $subtotal,
                'batch_no' => $item['batch_no'] ?? null,
                'expiry_date' => $item['expiry_date'] ?? null,
            ]);

            // =============================
            // 5. Stock update
            // =============================
            $product = Product::find($item['product_id']);
             
            if ($product) {
                $product->stock_quantity += $qty;
                $product->save();
            }
        }

        // =============================
        // 6. Update totals
        // =============================
        $purchase->total_amount = $totalAmount;
        $purchase->due_amount = max(0, $totalAmount - $purchase->paid_amount);
        $purchase->save();

        DB::commit();

        return response()->json([
            'status' => true,
            'msg' => 'Purchase saved successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'msg' => $e->getMessage()
        ]);
    }
}

public function update(Request $request,$id)

{
    
    DB::beginTransaction();

    try {

        $purchase = Purchase::findOrFail($request->hiddenId);

        // =========================
        // OLD DETAILS (rollback stock)
        // =========================
        $oldDetails = Purchase_detail::where('purchase_id', $id)->get();

        foreach ($oldDetails as $old) {

            $product = Product::find($old->product_id);

            if ($product) {
                // rollback old stock
                $product->decrement('stock_quantity', $old->quantity);
            }
        }

        // =========================
        // DELETE OLD DETAILS
        // =========================
        DB::table('purchase_details')
            ->where('purchase_id', $id)
            ->delete();

        // =========================
        // UPDATE PURCHASE
        // =========================
        $purchase->update([
            'supplier_id'   => $request->supplier_id,
            'purchase_date' => $request->purchase_date,
            'paid_amount'   => $request->paid_amount ?? 0,
        ]);

        // =========================
        // NEW DETAILS INSERT
        // =========================
        $products = $request->products ?? [];
        $totalAmount = 0;

        $seen = []; // prevent duplicate product

        foreach ($products as $item) {

            if (!isset($item['product_id'])) continue;

            $pid = $item['product_id'];

            // skip duplicate product in same request
            if (in_array($pid, $seen)) continue;
            $seen[] = $pid;

            $qty   = (float) ($item['quantity'] ?? 0);
            $price = (float) ($item['purchase_price'] ?? 0);

            $subtotal = $qty * $price;
            $totalAmount += $subtotal;

            Purchase_detail::create([
                'purchase_id'    => $id,
                'product_id'     => $pid,
                'quantity'       => $qty,
                'purchase_price' => $price,
                'total_price'    => $subtotal,
                'batch_no'       => $item['batch_no'] ?? null,
                'expiry_date'    => $item['expiry_date'] ?? null,
            ]);

            // add stock again
            $product = Product::find($pid);

            if ($product) {
                $product->increment('stock_quantity', $qty);
            }
        }

        // =========================
        // UPDATE TOTALS
        // =========================
        $purchase->update([
            'total_amount' => $totalAmount,
            'due_amount'   => max(0, $totalAmount - $purchase->paid_amount),
        ]);

        DB::commit();

        return response()->json([
            'status' => true,
            'msg' => 'Purchase updated successfully'
        ]);

    } catch (\Exception $e) {

        DB::rollBack();

        return response()->json([
            'status' => false,
            'msg' => $e->getMessage()
        ]);
    }
}


}