<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/name/{name}', function(string $name){
    return "welcome, $name!";

});

Route::get('/sum', function(Request $req){
    
    $n1 = $req->query('n1', 0);
    $n2 = $req->query('n2', 1);

    $sum = $n1 + $n2;

    return "The Sum of $n1 and $n2 is  $sum";

});
Route::get('/salary', function(){

    return view('calculator.form');

})->name('salary.form');
Route::post('/salary', function(Request $request){
    $name = $request->input('name');
    $rate = $request->input('rate');
    $hrs = $request->input('hrs');

    $salary = $rate * $hrs;
    $data = [
        'name' => $name,
        'rate' => $rate,
        'hrs' => $hrs,
        'salary' => $salary
    ];

   return view('calculator.result' , $data);       
})->name('salary.result');