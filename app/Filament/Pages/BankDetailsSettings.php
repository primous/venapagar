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

    protected static string|UnitEnum|null $navigationGroup = 'Administración';

    protected static ?string $navigationLabel = 'Datos bancarios';

    protected static ?string $title = 'Datos bancarios para transferencias';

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
                Section::make('Cuenta de cobro')
                    ->description('Estos datos se muestran al cliente en el paso «Pago» del pedido para que haga la transferencia.')
                    ->columns(2)
                    ->schema([
                        TextInput::make('bank_name')->label('Banco')->required()->maxLength(120),
                        TextInput::make('bank_beneficiary')->label('Nombre del beneficiario')->required()->maxLength(160),
                        TextInput::make('bank_account')->label('Número de cuenta (IBAN)')->required()->maxLength(64),
                        TextInput::make('bank_bic')->label('BIC / SWIFT')->maxLength(20),
                        Textarea::make('bank_instructions')
                            ->label('Instrucciones para el cliente')
                            ->helperText('Opcional. Por ejemplo: plazo para realizar la transferencia.')
                            ->rows(3)
                            ->columnSpanFull(),
                    ]),
                Section::make('Código de descuento')
                    ->description('Código que se muestra en el paso «Resumen» para que el cliente lo copie y lo pegue. Déjalo vacío para no ofrecerlo. (El 5 % por pago inmediato del paso «Pago» es automático y no depende de este código.)')
                    ->columns(2)
                    ->schema([
                        TextInput::make('transfer_bonus_code')
                            ->label('Código de descuento')
                            ->placeholder('PAGOYA5')
                            ->maxLength(32)
                            ->formatStateUsing(fn ($state) => $state ? strtoupper($state) : $state)
                            ->dehydrateStateUsing(fn ($state) => $state ? strtoupper(trim($state)) : null),
                        TextInput::make('transfer_bonus_percent')
                            ->label('Porcentaje de descuento')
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
                        Action::make('save')->label('Guardar datos bancarios')->submit('save'),
                    ]),
                ]),
        ]);
    }

    public function save(): void
    {
        BankDetails::save($this->form->getState());

        Notification::make()->title('Datos bancarios guardados')->success()->send();
    }
}
