<?php

use App\Models\post;
use Illuminate\Http\Request;
use Termwind\Components\Raw;
use App\Http\Resources\Postresource;
use Illuminate\Support\Facades\Route;
use App\Http\Requests\StorePostRequest;
use App\Http\Controllers\PostController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});


// Route::get('/post' , function(){
//     return Postresource::collection(post::all()) ;
// });
// Route::get('/post/{id}',function(Request $request , $id){
//     $post = post::findOrFail($id);
//     return $post;
// });


// Route::post('/post',function(StorePostRequest $request){
// //     $validated = $request->validate([
// //         'title'=>'required|string',
// //         'content'=>'required|string',
// //     ],[
// //      'title.required'=>'tu doit entrer le titre de publiciter',
// //      'content.required'=>'tu doit entrer le contunu de publiciter',
// //     ]

// // );
//      $post = post::create($request->validated());

//  return response()->json([
//         'messages' => 'Ton message est bien créé ✅',
//         'data' => $post
//     ], 201);

//     // return post::create($request->only(['title','content']));

// });


// Route::put('/post/{id}',function(Request $request ,$id){
//     $post = post::findOrFail($id);
//     $post->update($request->only(['title','content']));
//     return new Postresource($post);
// });
// Route::delete('/post/{id}',function(Request $request , $id){
//     $post = post::findOrFail($id);
//     $post->delete();
//     return response()->json([
//         'message'=>'Delete Successfully',
//     ]);

// });


Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth:sanctum');

// حماية مسارات الـ posts
Route::middleware('auth:sanctum')->group(function() {

Route::get('/post' , function(){
    return Postresource::collection(post::all()) ;
});
Route::get('/post/{id}',function(Request $request , $id){
    $post = post::findOrFail($id);
    return $post;
});


Route::post('/post',function(StorePostRequest $request){
//     $validated = $request->validate([
//         'title'=>'required|string',
//         'content'=>'required|string',
//     ],[
//      'title.required'=>'tu doit entrer le titre de publiciter',
//      'content.required'=>'tu doit entrer le contunu de publiciter',
//     ]

// );
     $post = post::create($request->validated());

 return response()->json([
        'messages' => 'Ton message est bien créé ✅',
        'data' => $post
    ], 201);

    // return post::create($request->only(['title','content']));

});


Route::put('/post/{id}',function(Request $request ,$id){
    $post = post::findOrFail($id);
    $post->update($request->only(['title','content']));
    return new Postresource($post);
});
Route::delete('/post/{id}',function(Request $request , $id){
    $post = post::findOrFail($id);
    $post->delete();
    return response()->json([
        'message'=>'Delete Successfully',
    ]);

});
});
