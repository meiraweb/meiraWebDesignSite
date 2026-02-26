<?php

use App\Http\Controllers\site\PagSiteController;
use Illuminate\Support\Facades\Route;

Route::get('/produto_hospedagem', [PagSiteController::class, 'hospedagem'])->name('produto_hospedagem');
Route::get('/produto_sites', [PagSiteController::class, 'sites'])->name('produto_sites');
Route::get('/sobre_a_empresa', [PagSiteController::class, 'sobreEmpresa'])->name('sobre_a_empresa');
Route::get('/produto_site_dinamico', [PagSiteController::class, 'siteDinamico'])->name('produto_site_dinamico');
Route::get('/produto_manutencao', [PagSiteController::class, 'manutencao'])->name('produto_manutencao');
Route::get('/contato', [PagSiteController::class, 'contato'])->name('contato');

