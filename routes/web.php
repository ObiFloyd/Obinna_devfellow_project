<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\PostController;

// Route::get('/', function () {
//     return view('welcome');
// });

// Route::get('/about', function () {
//     return 'Welcome to the about page';;
// });

// // Route to user - return an array 

// Route::get('/user', function () {
//     return ['Yusuf','Obinna', 'Maggie'];
// });


// // Returning JSON object
// //Route::get('/contact', function () {
//     return response () -> json ([
//         'name' => 'Yusuf',
//         'state' => 'Lagos',
//         'country' => 'Nigeria'
//     ]);
// //});

// // The About page
// //Route::get('/', function () {
//     return view('about');
// //});

// //Route::get('/about', function () {
//   //  return 'Welcome to the home page';;
// //});


//Route::get('/products', [ProductController::class, 'index']);

   // Show all post
Route::get('/post', [PostController::class, 'index']);

    // Show the form for creating a new post
Route::get('/post/create', [PostController::class, 'create']);

    // Store a new post
Route::post('/post', [PostController::class, 'store']);   

 // Show a single post
Route::get('/post/{post}', [PostController::class, 'show']);

 // Show the form to edit a post    
Route::get('/post/{post}/edit', [PostController::class, 'edit']);
    
    // Update the post  
Route::put('/post/{post}', [PostController::class, 'update']);
    
    // Delete the post
Route::delete('/post/{post}', [PostController::class, 'destroy']);