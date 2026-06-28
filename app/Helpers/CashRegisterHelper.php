<?php

namespace App\Helpers;

use App\Models\CashRegister;
use App\Models\CashRegisterTransaction;
use Illuminate\Support\Collection;

class CashRegisterHelper
{
    public static function isOpen(CashRegister $cashRegister): bool
    {
        return $cashRegister->open_at !== null
            && $cashRegister->close_at === null
            && $cashRegister->open_at < now();
    }

    /**
     * @param  Collection<int, CashRegisterTransaction>|array<int, CashRegisterTransaction>  $transactions
     */
    public static function calculateNetFromTransactions(Collection|array $transactions): float
    {
        $txs = $transactions instanceof Collection ? $transactions : collect($transactions);

        $net = 0.0;
        foreach ($txs as $tx) {
            $amount = (float) $tx->amount;

            if ($tx->type === CashRegisterTransaction::TYPE_WITHDRAW) {
                $net -= $amount;
            } else {
                $net += $amount;
            }
        }

        return round($net, 2);
    }

    /**
     * Computes expected closing balance from opening balance + transactions net.
     *
     * @param  Collection<int, CashRegisterTransaction>|array<int, CashRegisterTransaction>  $transactions
     */
    public static function calculateExpectedClosingBalance(
        float $openingBalance,
        Collection|array $transactions
    ): float {
        return round($openingBalance + self::calculateNetFromTransactions($transactions), 2);
    }
}
