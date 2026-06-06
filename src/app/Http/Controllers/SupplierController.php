<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
<<<<<<< HEAD
use App\Models\Supplier;
use App\Validator\SupplierValidator;
=======
>>>>>>> origin/main

use App\Models\Supplier;
use App\Validator\SupplierValidator;


class SupplierController extends Controller
{
    public function index(){

<<<<<<< HEAD

=======
<<<<<<< HEAD
>>>>>>> aminul
       $results = Supplier::where('status_code', 1)->orderBy('sort_order', 'asc')->paginate(10);
        
       return view('supplier', ['results'=>$results]);

    }

    public function store(Request $request){

        $validator = SupplierValidator::validate($request->all());
        $errors    = $validator->errors();

        if($errors->any()){
            return response()->json(['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()]);
        }else{
            try{
                $obj = new Supplier();
                $obj->supplier_name  = $request->supplier_name;
                $obj->phone   = $request->phone;
                $obj->email   =$request->email;
                $obj->address = $request->address;
                $obj->sort_order = $request->sort_order ?? 0;
                $obj->status_code = 1;
                $obj->user_id     = 1;
                $obj->save();
                return response()->json(['status' => true, 'msg' => 'Supplier registered successfully']);
            }catch(\Exception $e){
               dd($e->getMessage());
               return response()->json(['status' => false, 'msg' => false, 'msg' => 'Something went wrong']);
            }
        }
    }

    public function update(Request $request){

               $validator = SupplierValidator::validate($request->all());
               $errors    = $validator->errros();

               if($errors->any()){
                  return response()->json(['status' => false, 'err_field' => $errors, 'err_msg' => $errors->all()]);
               }else{
                  try{
                    $obj = Supplier::find($request->hiddenId);
                    if($obj){
                        $obj->supplier_name = $request->supplier_name;
                        $obj->phone        = $request->phone;
                        $obj->email        = $request->email;
                        $obj->address      = $request->address;
                        $obj->sort_order   = $request->sort_order ?? 0;
                        $obj->status_code = 1;
                        $obj->user_id     = 1;
                        $obj->save();
                        return response()->json(['status' => true, 'msg' => 'Supplier update successfully']);
                    }else{
                        return response()->json(['status', false, 'msg' => 'Supplier not found']);
                    }
                  }catch(\Exception $e){

                    // dd($e->getMessage());
                    return response()->json(['status' => false, 'msg' => 'Something went wrong']);

                  }
               }
    }    
    

    public function destroy(Request $request){
        try{
            $obj = Supplier::find($request->hiddenId);
            if($obj){
               $obj->status_code = 99;
               $obj->save();
               return response()->json(['status' => true, 'msg'  => 'Supplier deleted successfully']);
            }else{
                return response()->json(['status' => false, 'msg' => 'Supplier not found']);
            }
        }catch(\Exception $e){
            // dd($e->getMessage());
            return response()->json(['status' => false, 'msg' => 'Something went wrong']);
        }
<<<<<<< HEAD
    }

}

=======
    }

}
=======
    }

    public function 
}
>>>>>>> origin/main
>>>>>>> aminul
