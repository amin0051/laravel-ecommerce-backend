<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Brand;

class BrandController extends Controller
{
    public function index() {
      
        $brands = Brand::orderBy('created_at', 'DESC')->get();
        return response()->json([
            'status'  => 200,
            'data'    => $brands
        ]);

    }

    public function store(Request $request) {
           
        $validator = Validator::make($request->all(), [
             'name' => 'required'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors(),
            ], 400);
        }

        $brand = new Brand();
        $brand->name = $request->name;
        $brand->status = $request->status;
        $brand->save();
        
        return response()->json([
            'status' => 200,
            'message' => 'Brand added successfully',
            'data'    =>  $brand
        ], 200);
    }

    public function show($id) {

        $brand = Brand::find($id);

        if($brand == null) {
           return response()->json([
              'status' => 404,
              'message' => 'Brand not found.',
              'data' => []
           ], 404);
        }

        return response()->json([
            'status' => 200,
            'data'   => $brand
        ]);

    }

    public function update(Request  $request, $id) {

        $brand = Brand::find($id);

        if($brand == null) {
           return response()->json([
              'status' => 404,
              'message' => 'Brand not found.',
              'data' => []
           ], 404);
        }


        $validator = Validator::make($request->all(), [
             'name' => 'required'
        ]);

        if($validator->fails()) {
            return response()->json([
                'status' => 400,
                'errors' => $validator->errors(),
            ], 400);
        }

        
        $brand->name = $request->name;
        $brand->status = $request->status;
        $brand->save();
        
        return response()->json([

            'status' => 200,
            'message' => 'Brand Updated successfully',
            'data'    =>  $brand,
        ], 200);



    }

    public function destroy ($id) {

       $brand = Brand::find($id);

       if($brand == null) {
          return response()->json([
            'status' => 404,
            'message' => 'Brand not found',
            'data'    => []
          ], 404);
       }

       $brand->delete();

       return response()->json([
          'status' => 200,
          'message' => 'Brand deleted successfullly',
       ], 200);
    }
}
