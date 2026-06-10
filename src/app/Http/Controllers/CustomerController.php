<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use App\Validator\CustomerValidator;


class CustomerController extends Controller
{

    public function index(){

        $results = Customer::where('status_code', 1)->orderBy('sort_order', 'asc')->paginate(10);

        return view('customer', [
            'results' => $results
        ]);

    }
   
    public function store(Request $request){
     
        $validator = CustomerValidator::validate($request->all());
        $errors    = $validator->errors();

            if($errors->any()){
                return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
            }else{
                try{
                    $obj = new Customer();
                    $obj->customer_name = $request->customer_name;
                    $obj->email         = $request->email;
                    $obj->phone         = $request->phone;
                    $obj->address       = $request->address;
                    $obj->sort_order    = $request->sort_order ?? 0;
                    $obj->status_code   = 1;
                    $obj->user_id       = 1;
                    $obj->save();
                    return response()->json(['status' => true, 'msg' => 'Customer registered successfully']);
                }catch(\Exception $e){
                     // dd($e->getMessage());
                    return response()->json(['status' => false, 'msg' => 'Somethinsg went wrong']);
                }
            }
    }

    public function update(Request $request){

        $validator = CustomerValidator::validate($request->all());
        $errors    = $validator->errors();

        if($errors->any()){
            return ['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()];
        }else{
            try{
              $obj = Customer::find($request->hiddenId);
              if($obj){
                $obj->customer_name  = $request->customer_name;
                $obj->email          = $request->email;
                $obj->phone          = $request->phone;
                $obj->address        = $request->address;
                $obj->sort_order     = $request->sort_order ?? 0;
                $obj->status_code    = 1;
                $obj->user_id        = 1;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'Customer updated successfully']);
              }else{
                return response()->json(['status' => false, 'msg' => 'Customer not found']);
              }
            }catch(\Exception $e){
               dd($e->getMessage());
              return response()->json(['status' => false, 'msg' => 'Something went wrong']);
            }  
        }
    }

    public function destroy(Request $request){
        try{
            $obj = Customer::find($request->hiddenId);
            if($obj){
                $obj->status_code = 99;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'Customer deleted successfully']);
            }else{
                return response()->json(['status' => false, 'msg' => 'Customer not found']);
            }
        }catch(\Exception $e){
            // dd($e->getMessage());
            return response()->json(['status' => false, 'msg' => 'Somethinsg went wrong']);
        }
    }
   
}
