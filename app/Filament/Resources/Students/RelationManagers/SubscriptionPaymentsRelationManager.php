<?php

namespace App\Filament\Resources\Students\RelationManagers;

use App\Models\SubscriptionPayment;
use Filament\Actions\CreateAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class SubscriptionPaymentsRelationManager extends RelationManager
{
    protected static string $relationship = 'subscriptionPayments';

    protected static ?string $title = 'Subscription Payments';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                DatePicker::make('subscription_month')
                    ->label('Subscription Month')
                    ->required()
                    ->native(false)
                    ->displayFormat('F Y')
                    ->default(now()->startOfMonth())
                    ->helperText('Select any date in the subscription month; it will be recorded as that month.'),

                DateTimePicker::make('paid_at')
                    ->label('Payment Date & Time')
                    ->required()
                    ->native(false)
                    ->seconds(false)
                    ->default(now()),

                TextInput::make('amount')
                    ->label('Amount')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->step('0.01')
                    ->prefix('LKR')
                    ->placeholder('0.00'),

                Select::make('payment_method')
                    ->label('Payment Method')
                    ->required()
                    ->options(SubscriptionPayment::paymentMethodOptions())
                    ->native(false),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('reference_number')
            ->defaultSort('paid_at', 'desc')
            ->columns([
                TextColumn::make('subscription_month')
                    ->label('Subscription Month')
                    ->date('F Y')
                    ->sortable(),

                TextColumn::make('paid_at')
                    ->label('Payment Date & Time')
                    ->dateTime('M j, Y g:i A')
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Amount')
                    ->money('LKR')
                    ->sortable(),

                TextColumn::make('reference_number')
                    ->label('Reference Number')
                    ->copyable()
                    ->searchable(),

                TextColumn::make('payment_method')
                    ->label('Payment Method')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => SubscriptionPayment::paymentMethodLabel($state))
                    ->color(fn (?string $state): string => match ($state) {
                        SubscriptionPayment::METHOD_CARD => 'info',
                        SubscriptionPayment::METHOD_EZCASH => 'warning',
                        SubscriptionPayment::METHOD_MCASH => 'success',
                        SubscriptionPayment::METHOD_BANK_TRANSFER => 'gray',
                        default => 'gray',
                    }),

                TextColumn::make('recorder.name')
                    ->label('Recorded By')
                    ->placeholder('—')
                    ->toggleable(),
            ])
            ->headerActions([
                CreateAction::make()
                    ->label('Add Payment')
                    ->modalHeading('Add Subscription Payment')
                    ->authorize(true)
                    ->mutateFormDataUsing(function (array $data): array {
                        $data['subscription_month'] = SubscriptionPayment::normalizeSubscriptionMonth($data['subscription_month'] ?? null);
                        $data['reference_number'] = SubscriptionPayment::generateReferenceNumber(
                            $this->getOwnerRecord()->getKey(),
                            $data['paid_at'] ?? null,
                        );
                        $data['recorded_by'] = auth()->id();

                        return $data;
                    })
                    ->after(function (Model $record): void {
                        Notification::make()
                            ->title('Payment recorded')
                            ->body('Reference '.$record->reference_number.' saved.')
                            ->success()
                            ->send();
                    }),
            ])
            ->emptyStateHeading('No subscription payments')
            ->emptyStateDescription('Manually recorded subscription payments for this student will appear here.');
    }
}
