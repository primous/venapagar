<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use App\Filament\Resources\Orders\OrderResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Notifications\Notification;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        $canReview = fn () => ! (auth()->user()?->hasRole(UserRole::Preparateur) ?? true)
            && in_array($this->record->payment_status, [PaymentStatus::Pending, PaymentStatus::Review], true);

        return [
            Action::make('customer_tracking')
                ->label('Suivi client')
                ->color('gray')
                ->icon('heroicon-o-truck')
                ->url(fn (): string => $this->record->trackingUrl(), shouldOpenInNewTab: true),
            Action::make('approve_payment')
                ->label('Valider le paiement')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible($canReview)
                ->requiresConfirmation()
                ->modalDescription('Confirmez que le virement est bien arrivé sur le compte avec le montant et la référence exacts.')
                ->action(function () {
                    $this->record->payments()->latest()->first()?->update([
                        'status' => PaymentStatus::Paid,
                        'paid_at' => now(),
                        'reviewed_at' => now(),
                        'reviewed_by' => auth()->id(),
                    ]);
                    $this->record->update([
                        'payment_status' => PaymentStatus::Paid,
                        'status' => $this->record->status === OrderStatus::Pending ? OrderStatus::Paid : $this->record->status,
                    ]);
                    $this->refreshFormData(['payment_status', 'status']);
                    Notification::make()->title('Paiement validé')->success()->send();
                }),
            Action::make('reject_payment')
                ->label('Refuser le paiement')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible($canReview)
                ->requiresConfirmation()
                ->modalDescription('Marque le paiement comme non reçu. Contactez le client pour régulariser la situation.')
                ->action(function () {
                    $this->record->payments()->latest()->first()?->update([
                        'status' => PaymentStatus::Failed,
                        'reviewed_at' => now(),
                        'reviewed_by' => auth()->id(),
                    ]);
                    $this->record->update(['payment_status' => PaymentStatus::Failed]);
                    $this->refreshFormData(['payment_status']);
                    Notification::make()->title('Paiement refusé')->warning()->send();
                }),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
