<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class Client extends Model
{
    use HasFactory;

    public const PROGRAMMES = [
        'aesthetic' => 'The Aesthetic Program',
        'hourglass' => 'The Hourglass Aesthetic Program',
    ];

    public const STATUS_NEW_REGISTERED = 'new_registered';
    public const STATUS_IN_PROGRESS = 'in_progress';
    public const STATUS_PLAN_ENDED = 'plan_ended';

    protected $fillable = [
        'client_code',
        'full_name',
        'programme',
        'whatsapp_number',
        'status',
        'current_month',
        'months_paid',
        'month_started_at',
        'hevy_added',
        'ended_noted',
        'plan_ended_at',
    ];

    protected function casts(): array
    {
        return [
            'current_month' => 'integer',
            'months_paid' => 'integer',
            'month_started_at' => 'date',
            'hevy_added' => 'boolean',
            'ended_noted' => 'boolean',
            'plan_ended_at' => 'date',
        ];
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function nextUnpaidMonth(): ?int
    {
        $maxPaid = (int) ($this->relationLoaded('payments')
            ? ($this->payments->max('month_number') ?? 0)
            : ($this->payments()->max('month_number') ?? 0));

        return $maxPaid >= 6 ? null : $maxPaid + 1;
    }

    public function computedPlanEndDate(): ?Carbon
    {
        if (! $this->month_started_at) {
            return null;
        }

        return $this->month_started_at->copy()->addMonth();
    }

    /**
     * Create a client with a monotonically increasing, never-reused BWD code.
     *
     * @param  array{full_name: string, programme?: string|null}  $attributes
     */
    public static function createWithNextCode(array $attributes): self
    {
        return DB::transaction(function () use ($attributes): self {
            $startNumber = max(1, (int) config('admin.client_start_number', 2));
            $now = now();

            $counter = DB::table('admin_counters')
                ->where('key', 'client_code')
                ->lockForUpdate()
                ->first();

            $nextNumber = $counter
                ? max($startNumber, (int) $counter->value + 1)
                : $startNumber;

            // Ensure no collision with any pre-existing client_code rows.
            $existingCodes = static::query()->pluck('client_code');
            foreach ($existingCodes as $code) {
                if (preg_match('/^BWD(\d+)$/', (string) $code, $matches)) {
                    $numeric = (int) $matches[1];
                    if ($numeric >= $nextNumber) {
                        $nextNumber = $numeric + 1;
                    }
                }
            }

            if ($counter) {
                DB::table('admin_counters')
                    ->where('key', 'client_code')
                    ->update([
                        'value' => $nextNumber,
                        'updated_at' => $now,
                    ]);
            } else {
                DB::table('admin_counters')->insert([
                    'key' => 'client_code',
                    'value' => $nextNumber,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }

            return static::create([
                'client_code' => sprintf('BWD%04d', $nextNumber),
                'full_name' => $attributes['full_name'],
                'programme' => $attributes['programme'] ?? null,
            ]);
        });
    }

    public function programmeLabel(): ?string
    {
        if (! $this->programme) {
            return null;
        }

        return self::PROGRAMMES[$this->programme] ?? ucfirst($this->programme);
    }
}
