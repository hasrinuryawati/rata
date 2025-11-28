<?php

namespace App\Banking;

class WithdrawalTransaction extends BaseTransaction
{
    public function execute() : void
    {
        $this->inDatabasetransaction(function() {
            if ($this->amount <= 0) {
                throw new \InvalidArgumentException("Jumlah deposit harus lebih dari 0.");
            }

            if ($this->source->balance < $this->amount) {
                throw new \RuntimeException('Saldo tidak mencukupi');
            }

            $this->source->balance -= $this->amount;
            $this->source->save();

            $this->record(
                account: $this->source,
                type: 'withdraw',
                amount: $this->amount,
                description: $this->description ?? 'Penarikan'
            );
        });
    }
}