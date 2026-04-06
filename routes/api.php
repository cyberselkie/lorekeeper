<?php

use Illuminate\Http\Request;

use App\Models\User\User;
use App\Models\Character\Character;
use App\Models\Item\Item;
use App\Models\Feature\Feature;
use App\Models\Rarity;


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

Route::get('/user/{name}/characters', function (string $name) {
    $user_id = User::where('name', $name)->first()->id;
    $characters = (Character::where('user_id', $user_id)
    ->orderBy('slug')
    ->get());
    $chars = [];
    foreach ($characters as $character) {
        $chars[] = $character->slug;
    }
    return response()->json($chars);
});

Route::get('/rarity/{name}', function (string $name) {
    $rarity = Rarity::where('name', $name)->first();
    return response()->json($rarity);
});

Route::get('/traits/n/{name}', function (string $name) {
    $feat = Feature::where('name', $name)->first();
    return response()->json($feat);
});

Route::get('/traits/r/{name}', function (string $name) {
    $rare = Rarity::where('name', $name)->first()->id;
    $feats = Feature::where('rarity_id', $rare)->get();
    $chars = [];
    foreach ($feats as $feat) {
        $chars[] = $feat->name;
    };
    return response()->json($chars);
});
