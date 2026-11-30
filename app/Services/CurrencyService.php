<?php

namespace App\Services;

use App\Models\Budget;
use App\Models\Receipt;
use App\Models\ReceiptItem;
use App\Models\SavingGoal;
use App\Models\SavingGoalContribution;
use App\Models\Transaction;
use App\Models\User;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class CurrencyService
{
    /**
     * Supported currencies and their rates relative to 1 USD.
     * 1 USD = 16,000 IDR, 0.92 EUR, 1.35 SGD, 155 JPY
     */
    public const SUPPORTED_CURRENCIES = [
        'IDR' => [
            'name' => 'Rupiah Indonesia (IDR)',
            'symbol' => 'Rp',
            'rate_to_usd' => 16000.0,
            'decimals' => 0,
        ],
        'USD' => [
            'name' => 'US Dollar (USD)',
            'symbol' => '$',
            'rate_to_usd' => 1.0,
            'decimals' => 2,
        ],
        'EUR' => [
            'name' => 'Euro (EUR)',
            'symbol' => '€',
            'rate_to_usd' => 0.92,
            'decimals' => 2,
        ],
        'SGD' => [
            'name' => 'Singapore Dollar (SGD)',
            'symbol' => 'S$',
            'rate_to_usd' => 1.35,
            'decimals' => 2,
        ],
        'JPY' => [
            'name' => 'Japanese Yen (JPY)',
            'symbol' => '¥',
            'rate_to_usd' => 155.0,
            'decimals' => 0,
        ],
    ];

    public static function supportedCurrencies(): array
    {
        return self::SUPPORTED_CURRENCIES;
    }

    public static function isValid(string $currency): bool
    {
        return array_key_exists(strtoupper($currency), self::SUPPORTED_CURRENCIES);
    }

    /**
     * Calculate conversion multiplier from $from to $to.
     */
    public static function conversionRate(string $from, string $to): float
    {
        $from = strtoupper($from);
        $to = strtoupper($to);

        if ($from === $to) {
            return 1.0;
        }

        $fromUsd = self::SUPPORTED_CURRENCIES[$from]['rate_to_usd'] ?? 1.0;
        $toUsd = self::SUPPORTED_CURRENCIES[$to]['rate_to_usd'] ?? 1.0;

        // amount in USD = amount_from / fromUsd
        // amount in TO = (amount_from / fromUsd) * toUsd
        return $toUsd / $fromUsd;
    }

    /**
     * Convert an amount from one currency to another.
     */
    public static function convert(float|int|string $amount, string $from, string $to): float
    {
        $num = (float) $amount;
        $rate = self::conversionRate($from, $to);
        $decimals = self::SUPPORTED_CURRENCIES[strtoupper($to)]['decimals'] ?? 2;

        return round($num * $rate, $decimals);
    }

    /**
     * Convert all user monetary amounts in database when switching currency.
     */
    public function convertUserData(User $user, string $targetCurrency): void
    {
        $targetCurrency = strtoupper($targetCurrency);
        $sourceCurrency = strtoupper($user->currency ?: 'IDR');

        if (! self::isValid($targetCurrency) || $sourceCurrency === $targetCurrency) {
            return;
        }

        $rate = self::conversionRate($sourceCurrency, $targetCurrency);
        $decimals = self::SUPPORTED_CURRENCIES[$targetCurrency]['decimals'] ?? 2;

        DB::transaction(function () use ($user, $rate, $decimals, $targetCurrency) {
            // 1. Wallets initial_balance
            Wallet::where('user_id', $user->id)
                ->whereNotNull('initial_balance')
                ->each(function (Wallet $wallet) use ($rate, $decimals) {
                    $wallet->initial_balance = round((float) $wallet->initial_balance * $rate, $decimals);
                    $wallet->saveQuietly();
                });

            // 2. Transactions amount
            Transaction::where('user_id', $user->id)
                ->whereNotNull('amount')
                ->each(function (Transaction $transaction) use ($rate, $decimals) {
                    $transaction->amount = round((float) $transaction->amount * $rate, $decimals);
                    $transaction->saveQuietly();
                });

            // 3. Budgets amount
            Budget::where('user_id', $user->id)
                ->whereNotNull('amount')
                ->each(function (Budget $budget) use ($rate, $decimals) {
                    $budget->amount = round((float) $budget->amount * $rate, $decimals);
                    $budget->saveQuietly();
                });

            // 4. Saving Goals target_amount & saved_amount
            SavingGoal::where('user_id', $user->id)
                ->each(function (SavingGoal $goal) use ($rate, $decimals) {
                    $goal->target_amount = round((float) $goal->target_amount * $rate, $decimals);
                    $goal->saved_amount = round((float) $goal->saved_amount * $rate, $decimals);
                    $goal->saveQuietly();
                });

            // 5. Saving Goal Contributions amount
            SavingGoalContribution::whereHas('savingGoal', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->each(function (SavingGoalContribution $contribution) use ($rate, $decimals) {
                $contribution->amount = round((float) $contribution->amount * $rate, $decimals);
                $contribution->saveQuietly();
            });

            // 6. Receipts total
            Receipt::where('user_id', $user->id)
                ->whereNotNull('total')
                ->each(function (Receipt $receipt) use ($rate, $decimals) {
                    $receipt->total = round((float) $receipt->total * $rate, $decimals);
                    $receipt->saveQuietly();
                });

            // 7. Receipt Items unit_price & subtotal
            ReceiptItem::whereHas('receipt', function ($query) use ($user) {
                $query->where('user_id', $user->id);
            })->each(function (ReceiptItem $item) use ($rate, $decimals) {
                $item->unit_price = round((float) $item->unit_price * $rate, $decimals);
                $item->subtotal = round((float) $item->subtotal * $rate, $decimals);
                $item->saveQuietly();
            });

            // 8. Update user currency
            $user->currency = $targetCurrency;
            $user->saveQuietly();
        });
    }
}
