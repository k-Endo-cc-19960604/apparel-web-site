<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class FavoriteController extends Controller
{
    public function toggle(Product $product)
    {
        $user=auth()->user();

        if($user->favorites()->where('product_id',$product->id)->exists()){
           $user->favorites()->detach($product->id);
           $status='removed';
        }else{
            $user->favorites()->attach($product->id);
            $status='added';
        }
        return response()->json([
            'status'=>$status,
            'product_id'=>$product->id
        ]);
    }
}
 