<?php

namespace App\Banking;

use App\Models\Account;

class TransferTransaction extends BaseTransaction
{
    public function execute() : void
    {
        if (!$this->target instanceof Account) {
            throw new \RuntimeException("Target account harus diisi untuk transfer");
        }

        if ($this->source->id === $this->target->id) {
            throw new \RuntimeException("Tidak bisa transfer ke akun yang sama");
        }

        $this->inDatabaseTransaction(function()
        {
            if ($this->amount <= 0) {
                throw new \InvalidArgumentException("Jumlah transfer harus lebih dari 0");
            }

            if ($this->source->balance < $this->amount) {
                throw new \RuntimeException("Saldo tidak cukup");
            }

            $this->source->balance -= $this->amount;
            $this->source->save();

            $this->target->balance += $this->amount;
            $this->target->save();

            $desc = $this->description ?? 'Transfer';

            $this->record(
                account: $this->source,
                type: 'transfer_out',
                amount: $this->amount,
                description: $desc . ' ke ' . $this->target->number,
                related: $this->target
            );

            $this->record(
                account: $this->target,
                type: 'transfer_in',
                amount: $this->amount,
                description: $desc . ' dari ' . $this->source->number,
                related: $this->source
            );
        });
    }
}