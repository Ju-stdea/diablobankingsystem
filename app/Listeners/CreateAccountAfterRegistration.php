<?php

namespace App\Listeners;

use App\Models\Account;
use Illuminate\Auth\Events\Registered;

class CreateAccountAfterRegistration
{
    public function handle(Registered $event): void
    {
        $user = $event->user;

        Account::create([
            'user_id' => $user->id,
            'account_number' =>  rand(1000000000, 9999999999),
            'balance' => 0.00,
        ]);
    }
}
