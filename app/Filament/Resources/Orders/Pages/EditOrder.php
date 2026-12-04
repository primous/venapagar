<?php

namespace App\Filament\Resources\Orders\Pages;

use App\Filament\Resources\Orders\OrderResource;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Enums\UserRole;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Notifications\Notification;
use Filament\Actions\ForceDeleteAction;
use Filament\Actions\RestoreAction;
use Filament\Resources\Pages\EditRecord;

class EditOrder extends EditRecord
{
    protected static string $resource = OrderResource::class;

    protected function getHeaderActions(): array
    {
        $canReview = fn () => ! (auth()->user()?->hasRole(UserRole::Preparateur) ?? true)
            && in_array($this->record->payment_status, [PaymentStatus::Pending, PaymentStatus::Review], true);

        return [
            Action::make('approve_payment')
                ->label('Validar pago')
                ->color('success')
                ->icon('heroicon-o-check-circle')
                ->visible($canReview)
                ->requiresConfirmation()
                ->modalDescription('Confirma que la transferencia ha llegado a la cuenta con el importe y la referencia correctos.')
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
                    Notification::make()->title('Pago validado')->success()->send();
                }),
            Action::make('reject_payment')
                ->label('Rechazar pago')
                ->color('danger')
                ->icon('heroicon-o-x-circle')
                ->visible($canReview)
                ->requiresConfirmation()
                ->modalDescription('Marca el pago como no recibido. Contacta con el cliente para resolverlo.')
                ->action(function () {
                    $this->record->payments()->latest()->first()?->update([
                        'status' => PaymentStatus::Failed,
                        'reviewed_at' => now(),
                        'reviewed_by' => auth()->id(),
                    ]);
                    $this->record->update(['payment_status' => PaymentStatus::Failed]);
                    $this->refreshFormData(['payment_status']);
                    Notification::make()->title('Pago rechazado')->warning()->send();
                }),
            DeleteAction::make(),
            ForceDeleteAction::make(),
            RestoreAction::make(),
        ];
    }
}
