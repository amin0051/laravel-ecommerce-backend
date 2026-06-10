<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;
use App\Models\Supplier;
use App\Models\Product;
use App\Validator\ProductValidator;


class ProductController extends Controller
{
    public function index(){

        
        $categories = ProductCategory::where('status_code', 1)
                    ->orderBy('sort_order', 'asc')
                    ->get();
        $suppliers  = Supplier::where('status_code', 1)
                    ->orderBy('sort_order', 'asc')
                    ->get();

        

        $results = Product::where('status_code', 1)->orderBy('sort_order', 'asc')->paginate(10);
        
        return view('product', [
            'results'    => $results,
            'categories' => $categories,
            'suppliers'  => $suppliers
            ]);

    }

    public function store(Request $request){
      
        $validator = ProductValidator::validate($request->all());
        $errors    = $validator->errors();

        if($errors->any()){
            return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
        }else{
            try{

                 $obj = new Product();
                 $obj->product_name = $request->product_name;
                 $obj->generic_name = $request->generic_name;
                 $obj->category_id  = $request->category_id;
                 $obj->supplier_id  = $request->supplier_id;
                 $obj->manufacturer = $request->manufacturer;
                 $obj->purchase_price = $request->purchase_price;
                 $obj->selling_price  = $request->selling_price;
                 $obj->stock_quantity = $request->stock_quantity ?? 0;
                 $obj->minimum_stock  = $request->minimum_stock ?? 0;
                 $obj->batch_no       = $request->batch_no;
                 $obj->expiry_date    = $request->expiry_date;
                 $obj->barcode        = $request->barcode;
                 $obj->sort_order     = $request->sort_order ?? 0;
                 $obj->status_code    = 1;
                 $obj->user_id        = 1;
                 $obj->save();
                 return response()->json(['status' => true, 'msg' => 'Product registered successfully']);

            }catch(\Exception $e){
                 // dd($e->getMessage());
                 return resposne()->json(['status' => false, 'msg' => 'Something went wrong']);
            }
        }
    }

    public function update(Request $request){

        $validator = ProductValidator::validate($request->all());
        $errors    = $validator->errors();

        if($errors->any()){
            return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
        }else{
            try{
                $obj = Product::find($request->hiddenId);
                if($obj){
                    $obj->product_name = $request->product_name;
                    $obj->generic_name = $request->generic_name;
                    $obj->category_id  = $request->category_id;
                    $obj->supplier_id  = $request->supplier_id;
                    $obj->manufacturer = $request->manufacturer;
                    $obj->purchase_price = $request->purchase_price;
                    $obj->selling_price  = $request->selling_price;
                    $obj->stock_quantity = $request->stock_quantity ?? 0;
                    $obj->minimum_stock  = $request->minimum_stock ??  0;
                    $obj->batch_no       = $request->batch_no;
                    $obj->expiry_date    = $request->expiry_date;
                    $obj->barcode        = $request->barcode;
                    $obj->sort_order     = $request->sort_order ?? 0;
                    $obj->status_code    = 1;
                    $obj->user_id        = 1;
                    $obj->save();
                    return response()->json(['status' => true, 'msg' => 'Product updated successfully']);
                }else{
                    return response()->json(['status' => false, 'msg' => 'Product not found']);
                }
            }catch(\Exception $e){
               // dd($e->getMessage());
               return response()->json(['status' => false, 'msg' => 'Something went wrong']);
            }
        }
    }

    public function destroy(Request $request){
          try{

            $obj = Product::find($request->hiddenId);

            if($obj){
                $obj->status_code = 99;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'Product deleted successfully']);
            }else{
                return response()->json(['status' => false, 'msg' => 'Product not found']);
            }

          }catch(\Exception $e){
            // dd($e->getMessage());
            return response()->json(['status' => false, 'msg' => 'Something went wrong']);
          }
    }
}

