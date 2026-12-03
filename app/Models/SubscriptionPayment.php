<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class SubscriptionPayment extends Model
{
    use HasFactory;

    public const METHOD_CARD = 'card';

    public const METHOD_EZCASH = 'ezcash';

    public const METHOD_MCASH = 'mcash';

    public const METHOD_BANK_TRANSFER = 'bank_transfer';

    /**
     * @var list<string>
     */
    protected $fillable = [
        'student_id',
        'subscription_month',
        'paid_at',
        'reference_number',
        'payment_method',
        'recorded_by',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'subscription_month' => 'date',
            'paid_at' => 'datetime',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function paymentMethodOptions(): array
    {
        return [
            self::METHOD_CARD => 'Card',
            self::METHOD_EZCASH => 'eZ Cash',
            self::METHOD_MCASH => 'mCash',
            self::METHOD_BANK_TRANSFER => 'Bank Transfer',
        ];
    }

    public static function paymentMethodLabel(?string $method): string
    {
        return self::paymentMethodOptions()[$method] ?? (string) $method;
    }

    public static function normalizeSubscriptionMonth(mixed $value): ?string
    {
        if (blank($value)) {
            return null;
        }

        return Carbon::parse((string) $value)->startOfMonth()->toDateString();
    }

    public function scopeForMonth(Builder $query, mixed $month): Builder
    {
        $normalized = self::normalizeSubscriptionMonth($month);

        if ($normalized === null) {
            return $query;
        }

        return $query->whereDate('subscription_month', $normalized);
    }

    /**
     * @return BelongsTo<Student, $this>
     */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
