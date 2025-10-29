<?php

namespace App\Http\Controllers;
use App\Models\Category;
use Illuminate\Http\Request;

class FrontendController extends Controller
{

    public function home()
    {
        $categories = Category::all();
        return view('frontend.home', compact('categories'));
    }


    public function about()
    {
        return view('frontend.about');
    }

     public function product()
    {
        return view('frontend.product');
    }


    public function contact()
    {
        return view('frontend.contact');
    }

     public function features()
    {
        return view('frontend.feature');
    }


}
