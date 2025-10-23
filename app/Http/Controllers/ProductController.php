<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index() {
        $title = "Products Page";
        $description = "We sell products of various kinds,and the best quality";
        $data = [
            'product one' => 'Iphone 16 Pro Max',
            'product two' => 'Samsung Galaxy S24 Ultra',
        ];

    

        // compact method
        //return view('product.index', compact('title', 'description'));

        //with method
        //return view('product.index')->with('title', $title);


        return view('product.index',['data'=> $data]);



    }

}
