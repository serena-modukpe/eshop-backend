<?php

use App\Http\Controllers\Auth\CustomAuthController;
use App\Http\Controllers\MarquesController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\ProduitsController;
use App\Http\Controllers\UtilisateursController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;

Route::group(
    [
        'prefix' => 'v01/web',
    ],
    function () {

        Route::post('login', [CustomAuthController::class, 'login']);
        // check code activation compte
        Route::get('/activation/compte/user/{code_activation}', [CustomAuthController::class, 'checkmailConfirmation'])->name('cn.checkmailActivation');

        //Route pour les catégories
        Route::get('categories/index/public', [CategoriesController::class, 'index']);

        Route::get('marques/index/public', [MarquesController::class, 'index']);
    }
);


Route::group(
    [
        'prefix' => 'v01/web',
        //'throttle:10,999999999', //Autorisé une requette toutes les 10secondes
        'middleware' => ['auth:api']
    ],
    function () {
        Route::post('logout', [CustomAuthController::class, 'logout']);

        Route::post('utilisateurs/store', [UtilisateursController::class, 'utilisateur_store']);
        Route::post('utilisateurs/index', [UtilisateursController::class, 'index']);

        //Route pour les catégories
        Route::get('categories/index', [CategoriesController::class, 'index']);
        Route::post('categories/store', [CategoriesController::class, 'store']);
        Route::get('categories/{ref}/edit', [CategoriesController::class, 'edit']);
        Route::put('categories/{ref}/update', [CategoriesController::class, 'update']);
        Route::delete('categories/{ref}/delete', [CategoriesController::class, 'destroy']);

        //Route pour les marques
        Route::get('marques/index', [MarquesController::class, 'index']);
        Route::post('marques/store', [MarquesController::class, 'store']);
        Route::get('marques/{ref}/edit', [MarquesController::class, 'edit']);
        Route::put('marques/{ref}/update', [MarquesController::class, 'update']);
        Route::delete('marques/{ref}/delete', [MarquesController::class, 'destroy']);

         //Route pour les produits
        Route::get('produits/index', [ProduitsController::class, 'index']);
        Route::post('produits/store', [ProduitsController::class, 'store']);
        Route::get('produits/{ref}/edit', [ProduitsController::class, 'edit']);
        Route::put('produits/{ref}/update', [ProduitsController::class, 'update']);
        Route::delete('produits/{ref}/delete', [ProduitsController::class, 'destroy']);
    }
);
