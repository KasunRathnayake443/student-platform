<?php

namespace App\Filament\Pages;

use App\Models\Student;
use App\Models\SubscriptionPayment;
use Filament\Actions\Action;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class Subscriptions extends Page implements HasTable
{
    use InteractsWithTable;

    protected string $view = 'filament.pages.subscriptions';

    protected static ?string $title = 'Subscriptions';

    protected static ?string $slug = 'subscriptions';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCreditCard;

    protected static string|\UnitEnum|null $navigationGroup = 'System';

    protected static ?int $navigationSort = 3;

    public function getTableQuery(): Builder
    {
        return Student::query()
            ->with([
                'user',
                'currentEnrollment.school',
                'currentEnrollment.grade',
            ])
            ->withCount('subscriptionPayments')
            ->withMax('subscriptionPayments as latest_payment_at', 'paid_at')
            ->withMax('subscriptionPayments as latest_subscription_month', 'subscription_month');
    }

    public function table(Table $table): Table
    {
        return $table
            ->heading('Student Subscriptions')
            ->description('View all students, review payment history, and manually record subscription payments.')
            ->query($this->getTableQuery())
            ->defaultSort('latest_payment_at', 'desc')
            ->columns([
                TextColumn::make('user.name')
                    ->label('Student')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->description(fn (Student $record): ?string => $record->user?->email),

                TextColumn::make('admission_no')
                    ->label('Admission No')
                    ->searchable()
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('currentEnrollment.school.name')
                    ->label('School')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('currentEnrollment.grade.name')
                    ->label('Grade')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('latest_subscription_month')
                    ->label('Latest Month')
                    ->date('F Y')
                    ->placeholder('No payments')
                    ->sortable(),

                TextColumn::make('latest_payment_at')
                    ->label('Last Paid At')
                    ->dateTime('M j, Y g:i A')
                    ->placeholder('—')
                    ->sortable(),

                TextColumn::make('latest_amount')
                    ->label('Last Amount')
                    ->state(fn (Student $record): ?string => $record->subscriptionPayments()->latest('paid_at')->latest('id')->first()?->amount)
                    ->money('LKR')
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('latest_reference_number')
                    ->label('Last Reference')
                    ->state(fn (Student $record): ?string => $record->subscriptionPayments()->latest('paid_at')->latest('id')->first()?->reference_number)
                    ->placeholder('—')
                    ->copyable()
                    ->limit(24)
                    ->toggleable(),

                TextColumn::make('latest_payment_method')
                    ->label('Last Method')
                    ->badge()
                    ->state(fn (Student $record): ?string => $record->subscriptionPayments()->latest('paid_at')->latest('id')->first()?->payment_method)
                    ->formatStateUsing(fn (?string $state): string => SubscriptionPayment::paymentMethodLabel($state))
                    ->color(fn (?string $state): string => match ($state) {
                        SubscriptionPayment::METHOD_CARD => 'info',
                        SubscriptionPayment::METHOD_EZCASH => 'warning',
                        SubscriptionPayment::METHOD_MCASH => 'success',
                        SubscriptionPayment::METHOD_BANK_TRANSFER => 'gray',
                        default => 'gray',
                    })
                    ->placeholder('—')
                    ->toggleable(),

                TextColumn::make('subscription_payments_count')
                    ->label('Payments')
                    ->badge()
                    ->color(fn (int $state): string => $state > 0 ? 'success' : 'gray')
                    ->sortable(),
            ])
            ->filters([
                SelectFilter::make('payment_method')
                    ->label('Latest Payment Method')
                    ->options(SubscriptionPayment::paymentMethodOptions())
                    ->query(function (Builder $query, array $data): Builder {
                        $value = $data['value'] ?? null;

                        if (blank($value)) {
                            return $query;
                        }

                        return $query->whereHas('subscriptionPayments', function (Builder $payments) use ($value): void {
                            $payments->where('payment_method', $value)
                                ->whereIn('id', function ($sub): void {
                                    $sub->selectRaw('MAX(id)')
                                        ->from('subscription_payments')
                                        ->groupBy('student_id');
                                });
                        });
                    }),
            ])
            ->recordActions([
                Action::make('addPayment')
                    ->label('Add Payment')
                    ->icon('heroicon-m-plus-circle')
                    ->color('primary')
                    ->modalHeading(fn (Student $record): string => 'Add Payment — '.($record->user?->name ?? 'Student'))
                    ->modalDescription('Record a manual subscription payment for this student.')
                    ->form([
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
                    ])
                    ->action(function (Student $record, array $data): void {
                        $referenceNumber = SubscriptionPayment::generateReferenceNumber(
                            $record->getKey(),
                            $data['paid_at'] ?? null,
                        );

                        $record->subscriptionPayments()->create([
                            'subscription_month' => SubscriptionPayment::normalizeSubscriptionMonth($data['subscription_month'] ?? null),
                            'paid_at' => $data['paid_at'],
                            'amount' => $data['amount'],
                            'reference_number' => $referenceNumber,
                            'payment_method' => $data['payment_method'],
                            'recorded_by' => auth()->id(),
                        ]);

                        Notification::make()
                            ->title('Payment recorded')
                            ->body('Reference '.$referenceNumber.' saved for '.($record->user?->name ?? 'this student').'.')
                            ->success()
                            ->send();
                    }),

                Action::make('history')
                    ->label('History')
                    ->icon('heroicon-m-clock')
                    ->color('gray')
                    ->modalHeading(fn (Student $record): string => 'Payment History — '.($record->user?->name ?? 'Student'))
                    ->modalWidth('4xl')
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Close')
                    ->modalContent(fn (Student $record) => view('filament.pages.subscription-payment-history', [
                        'student' => $record,
                        'payments' => $record->subscriptionPayments()->with('recorder')->orderByDesc('paid_at')->orderByDesc('id')->get(),
                    ])),
            ])
            ->emptyStateHeading('No students found')
            ->emptyStateDescription('Students in the platform will appear here.')
            ->paginated([10, 25, 50]);
    }
}
