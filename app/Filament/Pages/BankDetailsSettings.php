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
        $this->form->fill(BankDetails::get());
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->statePath('data')
            ->components([
                Section::make('Compte d’encaissement')
                    ->description('Ces informations sont affichées au client à l’étape « Résumé et paiement » pour effectuer le virement (le BIC / SWIFT apparaît en pied de page).')
                    ->columns(2)
                    ->schema([
                        TextInput::make('bank_name')->label('Banque')->required()->maxLength(120),
                        TextInput::make('bank_beneficiary')->label('Nom du bénéficiaire')->required()->maxLength(160),
                        TextInput::make('bank_account')->label('Numéro de compte (IBAN)')->required()->maxLength(64),
                        TextInput::make('bank_bic')->label('BIC / SWIFT')->helperText('Affiché dans le pied de page du site.')->maxLength(20),
                        Textarea::make('bank_instructions')
                            ->label('Instructions pour le client')
                            ->helperText('Optionnel. Par exemple : délai pour effectuer le virement.')
                            ->rows(3)
                            ->columnSpanFull(),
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
