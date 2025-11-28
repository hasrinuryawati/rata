<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use RuntimeException;

class Account extends Model
{
    use HasFactory;
    protected $table = 'accounts';
    protected $fillable = [
        'number',
        'name',
        'balance',
    ];

    protected $casts = [
        'balnce' => 'float',
    ];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function deposit(float $amount, ?string $description = null) : void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Jumlah deposit harus lebih dari 0.');
        }

        $this->balance += $amount;
        $this->save();

        $this->transactions()->create([
           'type' => 'deposit',
           'amount' => $amount,
           'description' => $description ?? 'Deposit',
        ]);
    }

    public function withdraw(float $amount, ?string $description = null) : void
    {
        if ($amount <= 0) {
            throw new \InvalidArgumentException('Jumlah penarikan harus lebih dari 0.');
        }

        if ($this->balance < $amount) {
            throw new \RuntimeException('Saldo tidak mencukupi.');
        }

        $this->balance -= $amount;
        $this->save();

        $this->transactions()->create([
            'type' => 'deposit',
            'amount' => $amount,
            'description' => $description ?? 'Penarikan',
        ]);
    }

    public function transferTo(Account $target, float $amount, ?string $description = null) : void
    {
        if ($this->id === $target->id) {
            throw new \RuntimeException("Tidak bisa transfer ke akun yang sama.");
        }

        app(\App\Banking\TransferTransaction::class)
            ->setSource($this)
            ->setTarget($target)
            ->setAmount($amount)
            ->setDescription($description)
            ->execute();
    }


}
