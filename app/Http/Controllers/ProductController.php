<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Product};
use Artesaos\SEOTools\Facades\SEOTools;

class ProductController extends Controller
{
    //
    public function index(Product $product){
        //dd($product);

        SEOTools::setTitle($product->title);
        SEOTools::setDescription($product->meta_description);
        SEOTools::addImages( asset($product->image) );

        return view('pages.product' , compact('product'));
    }
}
