<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Validator\ProductValidator;

class ProductController extends Controller
{

    public function index(){
        
        $productcategories = ProductCategory::where('status_code', 1)->orderBy('sort_order', 'asc')->get();
        $results = Product::select(
            'products.*',
            'product_categories.category_name',
            'suppliers.supplier_name'
        )
        ->Join('product_categories', 'products.category_id', '=', 'product_categories.id')
        ->Join('suppliers', 'products.supplier_id', '=', 'suppliers.id')
        ->where('products.status_code', 1)
        ->orderBy('products.sort_order', 'asc')
        ->paginate(10);
        
        return view('product', [
            'results'=>$results,
            'productcategories' => $productcategories
            ]);
  
    }

    public function store(Request $request){

       $validator = ProductValidator::validate($request->all());
       $errors   = $validator->errors();


       if($errors->any()){
        return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
       }else{

          try{

            $obj = new Product();
            $obj->product_name = $request->product_name;
            $obj->category_id  = $request->category_id;
            $obj->supplier_id  = $request->supplier_id;
            $obj->generic_name = $request->generic_name;
            $obj->strength     = $request->strength;
            $obj->unit         = $request->unit;
            $obj->sort_order   = $request->sort_order ?? 0;
            $obj->status_code  = 1;
            $obj->user_id      = 1;
            $obj->save();
            return response()->json(['status' => true, 'msg' => 'Product registered successfully']);

          }catch(\Exception $e){
            dd($e->getMessage());
            return response()->json(['status' => false, 'msg' => 'Something went wrong']);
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
                    $obj->product_name = $request->product->name;
                    $obj->category_id  = $request->category_id;
                    $obj->supplier_id  = $request->supplier_id;
                    $obj->strength      = $request->strength;
                    $obj->unit          = $request->unit;
                    $obj->sort_order    = $request->sort_order ?? 0;
                    $obj->status_code  = 1;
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

    public function destroy(Rrequest $request){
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
