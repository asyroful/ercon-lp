<?php

namespace App\Filament\Traits;

use Filament\Actions\Action;

trait CancelToIndex
{
    protected function getCancelFormAction(): Action
    {
        return parent::getCancelFormAction()
            ->url(static::getResource()::getUrl('index'));
    }
}
