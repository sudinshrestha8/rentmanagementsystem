<?php

namespace App\Filament\Resources\Leases\Actions;

use App\Models\Lease;
use Filament\Actions\Action;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DownloadContractAction
{
    public static function make(): Action
    {
        return Action::make('downloadContract')
            ->label('Download contract')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->visible(fn (Lease $record): bool => filled($record->contract_file))
            ->authorize('view')
            ->action(function (Lease $record): ?StreamedResponse {
                $path = (string) $record->contract_file;

                if (! Storage::disk('local')->exists($path)) {
                    Notification::make()
                        ->danger()
                        ->title('Contract file missing')
                        ->body('The uploaded contract could not be found in storage.')
                        ->send();

                    return null;
                }

                return Storage::disk('local')->download(
                    $path,
                    basename($path),
                    ['Content-Type' => 'application/pdf'],
                );
            });
    }
}
