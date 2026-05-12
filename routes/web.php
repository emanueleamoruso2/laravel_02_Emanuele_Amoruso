<?php

use Illuminate\Support\Facades\Route;
use \App\Http\Controllers\PublicController;

Route::get('/Home', [PublicController::class,'Home']);

Route::get('/ChiSiamo', [PublicController::class,'GetPeople'])->name('aboutUs');

Route::get('/INostriServizi', [PublicController::class,'Home'])->name('Servizi');


Route::get('/Dettaglio/Persona/{id}',[PublicController::class,'Dettaglio'])->name('Persone.detail');
// Traccia
// Creare un blog che sfrutti con named routes, array di dati e rotte parametriche
// Il blog dovra' avere le seguenti viste:
// Homepage;
// Chi siamo;
// Servizi;
// Pagine di dettaglio relative agli articoli del blog;
// Ovviamente sentitevi liberi, di creare il blog su quello che più vi piace (una vostra passione)
// Pushare tutto online con nome laravel_02_nome_cognome.
