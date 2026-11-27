<?php

namespace App\Http\Controllers\front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Stripe\Stripe;
use Stripe\PaymentIntent;

class OrderController extends Controller
{
    public function saveOrder(Request $request) {
        // i integrate start
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'status' => 401,
                'message' => 'Unauthorized access. Please login again.'
            ], 401);
        }

        // i integrate end

        if(!empty($request->cart)) {

            // save order in db
            $order = new Order();
            $order->name = $request->name;
            $order->email = $request->email;
            $order->address = $request->address;
            $order->mobile = $request->mobile;
            $order->state = $request->state;
            $order->zip  = $request->zip;
            $order->city = $request->city;
            $order->grand_total = $request->grand_total;
            $order->sub_total  = $request->sub_total;
            $order->discount  = $request->discount;
            $order->shipping   = $request->shipping;
            $order->payment_status = $request->payment_status;
            $order->payment_method = $request->payment_method;
            $order->status = $request->status;
            //$order->user_id  = $request->user()->id;
            $order->user_id  = $user->id;
            $order->save();

            // Save order items
            foreach ($request->cart as $item) {
                
                $orderItem = new OrderItem();
                $orderItem->order_id = $order->id;
                $orderItem->price = $item['qty'] * $item['price'];
                $orderItem->unit_price = $item['price'];
                $orderItem->qty   = $item['qty'];
                $orderItem->product_id = $item['product_id'];
                $orderItem->size =  $item['size'];
                $orderItem->name = $item['title'];
                $orderItem->save();
            }

            return response()->json([
                 'status' => 200,
                 'message' => 'You have successfullly placed your order.',
                 'id'      => $order->id
            ],200);

        } else {
           return response()->json([
             'status' => 400,
             'message' => 'Your cart is empty.'
           ],400);
        }

    }

    public function createPaymentIntent(Request $request) {
          try {

           if ($request->amount > 0) {

               Stripe::setApiKey(env('STRIPE_SECRET_KEY'));

               $paymentIntent = PaymentIntent::create([
                   'amount' => $request->amount,
                   'currency' => 'USD',
                   'payment_method_types' => ['card']
               ]);

               $clientSecret = $paymentIntent->client_secret;

                return response()->json([
                'status' => 200,
                'clientSecret' =>  $clientSecret
               ]);
              
           } else {
              return response()->json([
                'status' => 400,
                'message' => 'Amount must be greater than 0'
              ]);
           }
            
             
          } catch (\Exception $e) {

            return response()->json([
                'status' => 500,
                'message' => $e->getMessage()
            ], 500);

          }
    }
 


  
}
