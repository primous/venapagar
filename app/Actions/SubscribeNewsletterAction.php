<?php

namespace App\Actions;

use App\Enums\Universe;
use App\Models\NewsletterSubscriber;

class SubscribeNewsletterAction
{
    public function execute(string $email, string $universe = 'lena'): NewsletterSubscriber
    {
        $resolved = Universe::tryFrom($universe) ?? Universe::Lena;

        return NewsletterSubscriber::query()->updateOrCreate(
            ['email' => strtolower(trim($email)), 'universe' => $resolved->value],
            ['is_active' => true]
        );
    }
}
