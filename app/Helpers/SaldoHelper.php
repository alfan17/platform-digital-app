<?php

namespace App\Helpers;

use App\Models\User;
use App\Models\Mutation;
use Illuminate\Support\Facades\DB;

class SaldoHelper
{
    public static function tambahSaldo($user_id, $nominal, $description = null)
    {
        return DB::transaction(function () use ($user_id, $nominal, $description) {
            $user = User::lockForUpdate()->findOrFail($user_id);

            $previous_balance = $user->saldo;
            $new_balance = $previous_balance + $nominal;

            $user->update(['saldo' => $new_balance]);

            Mutation::create([
                'user_id' => $user_id,
                'type' => 'credit',
                'amount' => $nominal,
                'previous_balance' => $previous_balance,
                'new_balance' => $new_balance,
                'description' => $description ?? 'Saldo bertambah sebesar ' . number_format($nominal, 0, ',', '.'),
            ]);
        });
    }

    public static function kurangiSaldo($user_id, $nominal, $description = null)
    {
        return DB::transaction(function () use ($user_id, $nominal, $description) {
            $user = User::lockForUpdate()->findOrFail($user_id);

            if ($user->saldo < $nominal) {
                throw new \Exception('Saldo tidak cukup.');
            }

            $previous_balance = $user->saldo;
            $new_balance = $previous_balance - $nominal;

            $user->update(['saldo' => $new_balance]);

            Mutation::create([
                'user_id' => $user_id,
                'type' => 'debit',
                'amount' => $nominal,
                'previous_balance' => $previous_balance,
                'new_balance' => $new_balance,
                'description' => $description ?? 'Saldo berkurang sebesar ' . number_format($nominal, 0, ',', '.'),
            ]);
        });
    }
}
