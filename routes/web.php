<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/welcome', function() {
    echo "Welcome To Laravel";
});

Route::get('/task', function() {
    $task = ["Cooking, Coding, Sleeping"];
    // return $task;
    foreach($task as $arr) {
        echo $arr;
    }
});

Route::get('/task/{name}', function($name) {
    echo "Task Is: ${name}";
});

Route::get('task/{name}/{priority}', function($name, $priority) {
    echo "Task Is: ${name}<br>";
    echo "Priority of that task is: ${priority}";
});




