<?php
namespace App\Validator;

use Illuminate\Support\Facades\Validator;

class ProductValidator{
    public static function validate($request){
        $rules = [];

        if(isset($request["hiddenId"])){
            $rules["product_name"] = ['required', 'max:50', 
                        function ($attribute, $value, $fail) use ($request) {
                            if (\DB::table('products')
                                    ->whereRaw('LOWER(product_name)=?', [strtolower($value)])
                                    ->where('id', '!=', $request['hiddenId'])
                                    ->exists()) {
                                $fail('The '.$attribute.' has already been taken.');
                            }
                        }];
        }else{
           $rules["product_name"] = ['required', 'max:50',
                        function ($attribute, $value, $fail) {
                            $exists = \DB::table('products')
                                ->whereRaw('LOWER(product_name) = ?', [strtolower($value)])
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
            'product_name' => ' Product  Name' ,
            'sort_order' => 'Sort order',
        ];

        return Validator::make($request, $rules, $message, $attributes);
    
        
    }
}

?>