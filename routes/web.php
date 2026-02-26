<?php

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\site\HomeController;


Route::get('/', [HomeController::class, 'welcome'])->name('/');

//Chamar as rotas dentro da pasta /WEB de rota
foreach(File::allFiles(__DIR__.'/web')as $route_file){
    require $route_file->getPathname();
}
