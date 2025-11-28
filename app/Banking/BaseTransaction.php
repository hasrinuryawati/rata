<?php

namespace App\Banking;

use App\Models\Account;
use App\Models\Transaction;
use Illuminate\Support\Facades\DB;

abstract class BaseTransaction
{
    protected Account $source;
    protected ?Account $target = null;
    protected float $amount;
    protected ?string $description = null;

    public function setSource(Account $account) : static
    {
        $this->source = $account;
        return $this;
    }

    public function setTarget(?Account $account) : static
    {
        $this->target = $account;
        return $this;
    }

    public function setAmount(float $amount) : static
    {
        $this->amount = $amount;
        return $this;
    }

    public function setDescription(?string $description) : static
    {
        $this->description = $description;
        return $this;
    }

    abstract public function execute() : void;

    protected function record(
        Account $account,
        string $type,
        float $amount,
        ?string $description = null,
        ?Account $related = null
    ): Transaction {
        return $account->transactions()->create([
            'type'               => $type,
            'amount'             => $amount,
            'description'        => $description,
            'related_account_id' => $related?->id,
        ]);
    }

    protected function inDatabaseTransaction(callable $callback) : void
    {
        DB::transaction($callback);
    }
}