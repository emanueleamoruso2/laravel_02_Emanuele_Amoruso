<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PublicController;


// Traccia
// Creare un blog che sfrutti i controller, in quanto permettera' di separare la logica(business logic) dalle rotte
// Le viste all'interno del blog dovranno essere:
// Homepage
// Pagina indice (es. tutti gli articoli);
// Pagina di dettaglio;
// Pushare tutto online con nome laravel_03_nome_cognome.

Route::get('/Homepage',[PublicController::class,'GetHome'])->name('Homepage');

Route::get('/Articoli',[PublicController::class,'GetArticle'])->name('Articoli');

Route::get('/Dettaglio-Circuito/{name}',[PublicController::class,
'GetDetail'])->name('circuitodetail');