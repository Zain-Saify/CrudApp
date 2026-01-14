// routes/api.php
use App\Http\Controllers\ItemController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ItemController;

Route::apiResource('items',ItemController::class);
Route::get('/items', [ItemController::class)
Route::get('/items', [ItemController::class, 'index']);
Route::get('/items/{item}', [ItemController::class, 'show']);
Route::post('/items', [ItemController::class, 'store']);
Route::put('/items/{item}', [ItemController::class, 'update']);

Route::delete('/items/{item}', [ItemController::class, 'destroy']);
