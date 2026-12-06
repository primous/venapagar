<?php

namespace App\Filament\Pages;

use App\Enums\UserRole;
use App\Support\BankDetails;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Schemas\Components\Actions;
use Filament\Schemas\Components\EmbeddedSchema;
use Filament\Schemas\Components\Form;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use UnitEnum;

class BankDetailsSettings extends Page
{
    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingLibrary;

    protected static string|UnitEnum|null $navigationGroup = 'Administration';

    protected static ?string $navigationLabel = 'Coordonnées bancaires';

    protected static ?string $title = 'Coordonnées bancaires pour virements';

    protected static ?string $slug = 'datos-bancarios';

    /** @var array<string, mixed> */
    public ?array $data = [];

    public static function canAccess(): bool
    {
        return auth()->user()?->hasRole(UserRole::Admin) ?? false;
    }

    public function mount(): void
    {
        $data = BankDetails::get();
        $data['transfer_bonus_percent'] = $data['transfer_bonus_percent'] !== '' ? $data['transfer_bonus_percent'] : 5;
        $this->form->fill($data);
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Compte d’encaissement')
                    ->description('Ces informations sont affichées au client à l’étape « Paiement » de la commande pour effectuer le virement.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('bank_name')->label('Banque')->required()->maxLength(120),
                        TextInput::make('bank_beneficiary')->label('Nom du bénéficiaire')->required()->maxLength(160),
                        TextInput::make('bank_account')->label('Numéro de compte (IBAN)')->required()->maxLength(64),
                        TextInput::make('bank_bic')->label('BIC / SWIFT')->maxLength(20),
                        Textarea::make('bank_instructions')
                            ->label('Instructions pour le client')
                            ->helperText('Optionnel. Par exemple : délai pour effectuer le virement.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Code de réduction')
                    ->description('Code affiché à l’étape « Résumé » pour que le client le copie et l’applique. Laissez vide pour ne pas l’afficher. (Les 5 % de remise immédiate à l’étape « Paiement » sont automatiques.)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('transfer_bonus_code')
                            ->label('Code de réduction')
                            ->placeholder('PAGOYA5')
                            ->maxLength(32)
                            ->formatStateUsing(fn ($state) => $state ? strtoupper($state) : $state)
                            ->dehydrateStateUsing(fn ($state) => $state ? strtoupper(trim($state)) : null),
                        TextInput::make('transfer_bonus_percent')
                            ->label('Pourcentage de réduction')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(90)
                            ->suffix('%')
                            ->default(5),
                    ]),
            ]);
    }

    public function content(Schema $schema): Schema
    {
        return $schema->components([
            Form::make([EmbeddedSchema::make('form')])
                ->id('form')
                ->livewireSubmitHandler('save')
                ->footer([
                    Actions::make([
                        Action::make('save')->label('Enregistrer les coordonnées bancaires')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        BankDetails::save($this->form->getState());

        Notification::make()->title('Coordonnées bancaires enregistrées')->success()->send();
    }
}
