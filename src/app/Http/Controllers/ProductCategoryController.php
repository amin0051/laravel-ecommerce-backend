<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProductCategory;

class ProductCategoryController extends Controller
{

    public function index(){
        return view('productcategory');
    }

    public function store(Request $request){

        $obj = new ProductCategory();
        $obj->category_name = $request->category_name;
        $obj->sort_order    = $request->sort_order ?? 0;
        $obj->user_id  = 1;
        $obj->status_code = 1;
        $obj->save();

    }

    public function update(Request $request){
        $obj = ProductCategory::find($request->hiddenId);
        $obj->category_name = $request->category_name;
        $boj->sort_order = $request->sort_order ?? 0;
        $obj->user_id = 1;
        $obj->status_code = 1;
        $obj->save();
    }

    public function destroy(Request $request){
        $obj = ProductCategory::find($reequest->hiddenId);
        $obj->status_code = 99;
        $obj->save();
    }
}