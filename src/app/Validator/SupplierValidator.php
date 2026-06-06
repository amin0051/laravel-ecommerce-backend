<?php

namespace App\Validator;

use Illuminate\Support\Facades\Validator;

class SupplierValidator{
    public static function validate($request){
        $rules = [];

        if(isset($request["hiddenId"])){
            $rules["supplier_name"] = ['required', 'max:50', 
                        function ($attribute, $value, $fail) use ($request) {
                            if (\DB::table('suppliers')
                                    ->whereRaw('LOWER(supplier_name)=?', [strtolower($value)])
                                    ->where('id', '!=', $request['hiddenId'])
                                    ->exists()) {
                                $fail('The '.$attribute.' has already been taken.');
                            }
                        }];
        }else{
           $rules["supplier_name"] = ['required', 'max:50',
                        function ($attribute, $value, $fail) {
                            $exists = \DB::table('suppliers')
                                ->whereRaw('LOWER(supplier_name) = ?', [strtolower($value)])
                                ->exists();
                            if ($exists) {
                                $fail('The '.$attribute.' has already been taken.');
                            }
                        }]; 
        }

        //$rules["name"] = ['required', 'max:50'];
        $rules["sort_order"] = ['nullable', 'integer'];

        $message = [];
        $message['required'] = '[:attribute] is required';
        $message['max'] = '[:attribute] maximum :max characters';
        $message['sort_order.integer'] = '[:attribute] must be an integer';
       
        $attributes = [
            'supplier_name' => ' Supplier Name',
<<<<<<< HEAD
            'phone'         => ' Phone ',
=======
>>>>>>> aminul
            'sort_order' => 'Sort order',
        ];

        return Validator::make($request, $rules, $message, $attributes);
    
        
    }
}

?>