<?php

namespace App\Filament\Actions;

use Filament\Actions\DeleteAction as BaseDeleteAction;
use Filament\Notifications\Notification;
use Illuminate\Database\QueryException;

class SafeDeleteAction extends BaseDeleteAction
{
    public function setUp(): void
    {
        parent::setUp();

        $this
            ->requiresConfirmation()
            ->failureNotification(null)
            ->action(function ($record, $action) {
                try {
                    $record->delete();

                    $action->success();
                } catch (QueryException $e) {
                    if ($e->getCode() === '23000' && str_contains($e->getMessage(), 'foreign key constraint')) {
                        $action->failure();
                        Notification::make()
                            ->title('Unable to delete')
                            ->body('This item is still connected to other records. Please remove those first before deleting.')
                            ->danger()
                            ->send();
                        return;
                    }

                    throw $e;
                }
            });
    }
}
