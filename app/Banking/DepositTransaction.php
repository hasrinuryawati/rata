<?php

namespace App\Banking;

class DepositTransaction extends BaseTransaction
{
    public function execute() : void
    {
        $this->inDatabasetransaction(function() {
            if ($this->amount <= 0) {
                throw new \InvalidArgumentException("Jumlah deposit harus lebih dari 0.");
            }
            
            $this->source->balance += $this->amount;
            $this->source->save();

            $this->record(
                account: $this->source,
                type: 'deposit',
                amount: $this->amount,
                description: $this->description ?? 'Deposit'
            );
        });
    }
}