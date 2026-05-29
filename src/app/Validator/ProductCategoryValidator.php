<?php
namespace App\Validator;

use Illuminate\Support\Facades\Validator;

class ProductCategoryValidator{
    public static function validate($request){
        $rules = [];

        if(isset($request["hiddenId"])){
            $rules["category_name"] = ['required', 'max:50', 
                        function ($attribute, $value, $fail) use ($request) {
                            if (\DB::table('product_categories')
                                    ->whereRaw('LOWER(category_name)=?', [strtolower($value)])
                                    ->where('id', '!=', $request['hiddenId'])
                                    ->exists()) {
                                $fail('The '.$attribute.' has already been taken.');
                            }
                        }];
        }else{
           $rules["category_name"] = ['required', 'max:50',
                        function ($attribute, $value, $fail) {
                            $exists = \DB::table('product_categories')
                                ->whereRaw('LOWER(category_name) = ?', [strtolower($value)])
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
            'category_name' => ' Category Name',
            'sort_order' => 'Sort order',
        ];

        return Validator::make($request, $rules, $message, $attributes);
    
        
    }
}

?>