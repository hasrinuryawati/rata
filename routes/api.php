<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Models\Account;
use App\Banking\DepositTransaction;
use App\Banking\WithdrawalTransaction;
use App\Banking\TransferTransaction;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
//     return $request->user();
// });

Route::post('accounts/{account}/deposit', function (Request $request, Account $account, DepositTransaction $tx) {
    $tx->setSource($account)
        ->setAmount((float) $request->input('amount'))
        ->setDescription($request->input('description'))
        ->execute();

    return response()->json([
        'message' => 'Deposit berhasil',
        'balance' => $account->fresh()->balance,
    ]);
});

Route::post('accounts/{account}/withdraw', function (Request $request, Account $account, WithdrawalTransaction $tx) {
    $tx->setSource($account)
        ->setAmount((float) $request->input('amount'))
        ->setDescription($request->input('description'))
        ->execute();

    return response()->json([
        'message' => 'Penarikan berhasil',
        'balance' => $account->fresh()->balance,
    ]);
});

Route::post('accounts/{account}/transfer', function (Request $request, Account $account, TransferTransaction $tx) {
    $target = Account::where('number', $request->input('target_number'))->firstOrFail();

    $tx->setSource($account)
        ->setTarget($target)
        ->setAmount((float) $request->input('amount'))
        ->setDescription($request->input('description'))
        ->execute();

    return response()->json([
        'message' => 'Transfer berhasil',
        'source_alance' => $account->fresh()->balance,
        'target_balance' => $target->fresh()->balance,
    ]);
});