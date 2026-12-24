<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Credit extends Model
{
    protected $table = 'credit_customer';
    protected $guarded = [];

    /** Add money to the customer's running credit (the latest credit row), creating one if needed. */
    public static function addForCustomer(int $customerId, float $amount, ?string $ref = null): self
    {
        $credit = static::where('customer_id', $customerId)->lockForUpdate()->orderBy('id', 'desc')->first();

        if ($credit) {
            $credit->update(['amount' => round((float) $credit->amount + $amount, 2)]);
            return $credit;
        }

        return static::create(['customer_id' => $customerId, 'amount' => round($amount, 2), 'ref' => $ref]);
    }

    /** Delete a payment and move its amount back into the customer's credit. Returns the amount moved. */
    public static function refundPaymentToCredit(Payment $payment): float
    {
        return \DB::transaction(function () use ($payment) {
            $order = Order::with('customers')->find($payment->order_id);
            $customerId = $order?->customers->first()?->id;
            $amount = round((float) $payment->amount, 2);

            $payment->delete();
            $order?->update(['status' => 0]);

            if ($customerId && $amount > 0) {
                static::addForCustomer($customerId, $amount, $payment->ref);
                return $amount;
            }

            return 0.0;
        });
    }

    public function customers() {
        return $this->belongsToMany(Customer::class,'credit_customer','id','customer_id');
    }

}
