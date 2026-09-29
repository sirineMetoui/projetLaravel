<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;


Route::get('/', function () {
    return view('welcome');

});

Route::get('/bonjour',function(){
       echo "hi" ;
});

Route::get('/{id}',function($id){
      return "id: ".$id;    
});

Route::get('/test/{id?}',function($id=1){
      return "id=1 ouiii
";    
});

 Route::get('/advisor?age=22&interet=developpement',function($age,$interet){
      return "age: ".$age." interet: ".$interet;        
 })

;
Route::resource('products', ProductController::class);

Route::get('/advisor/{age}/{interet?}', [AdvisorController::class, 'show']);
;
