<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;

use App\Validator\ProductCategoryValidator;

class ProductCategoryController extends Controller
{

    public function index(){
        $results = ProductCategory::where('status_code', 1)->orderBy('sort_order', 'asc')->paginate(10);
        
        return view('productcategory', ['results'=>$results]);

        return view('productcategory');
    }

    public function store(Request $request){

        $validator = ProductCategoryValidator::validate($request->all());
        $errors    = $validator->errors();

        if($errors->any()){
            return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
        }else{

            try{
                $obj = new ProductCategory();
                $obj->category_name = $request->category_name;
                $obj->sort_order = $request->sort_order ?? 0;
                $obj->status_code = 1;
                $obj->user_id = 1;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'ProductCategory registered successfully']);
            }catch(\Exception $e){
                // dd($e->getMessage());
                return response()->json(['status' => false, 'msg' => 'Something went wrong']);
            }
        }

    }

    public function update(Request $request){

       $validator = ProductCategoryValidator::validate($request->all());
       $errors    = $validator->errors();

       if($errors->any()){

          return ['status' => false, 'err_field' => $errors, 'err_msg' => $errros->all()];

       }else{

        try{
            $obj = ProductCategory::find($request->hiddenId);
            if($obj){
                $obj->category_name = $request->category_name;
                $obj->sort_order = $request->sort_Oreder ?? 0;
                $obj->status_code = 1;
                $obj->user_id  = 1;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'ProductCategory Updateded successfullly']);
            }else{
                 return response()->json(['status' => false, 'msg' => 'ProductCategory Not found']);
            }
        }catch(\Exception $e){
            // dd($e->getMessage());
            return response()->json(['status' => false, 'msg'=> 'Something went wrong']);
            
        }

       }
       

    }

    public function destroy(Request $request){
         try{
            $obj = ProductCategory::find($request->hiddenId);
            if($obj){
                $obj->status_code = 99;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'ProductCategory Deleted successfuylly']);

            }else{
                return response()->json(['status' => false, 'msg' => 'ProductCategory not Fouund']);
            }
         }catch(\Exception $e){
             dd($e->getMessage());
            return response()->json([ 'status' => false, 'msg' => 'Something went wrong']);
         }
    }
}