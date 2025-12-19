<?php

namespace App\Observers;

use App\Models\Client;
use Illuminate\Support\Facades\Storage;

class ClientObserver
{
    public function saved(Client $client): void
    {
        if ($client->isDirty('logo_path')) {
            $old = $client->getOriginal('logo_path');
            if ($old && Storage::disk('public')->exists($old)) {
                Storage::disk('public')->delete($old);
            }
        }
    }

    public function deleted(Client $client): void
    {
        Storage::disk('public')->delete($client->logo_path);
    }
}
