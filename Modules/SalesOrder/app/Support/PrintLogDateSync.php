<?php

namespace Modules\SalesOrder\Support;

use Illuminate\Support\Carbon;
use Modules\ActivityLog\Core\ActivityLogger;
use Modules\ActivityLog\Enums\LogLevel;
use Modules\SalesOrder\Models\PrintLog;

class PrintLogDateSync
{
    /** @param iterable<PrintLog> $logs */
    public static function apply(iterable $logs, ?string $mfgDate, ?string $expDate, ?string $batchCode, ?string $userId): int
    {
        if (blank($expDate)) {
            return 0;
        }

        $mfg = self::normalize($mfgDate);
        $exp = self::normalize($expDate);
        $batchCode = trim((string) $batchCode) ?: null;

        $changed = 0;
        foreach ($logs as $log) {
            $oldMfg = $log->mfg_date?->toDateString();
            $oldExp = $log->exp_date?->toDateString();
            if ($oldMfg === $mfg && $oldExp === $exp) {
                continue;
            }

            $oldBatchCode = $log->batch_code;
            $log->update(['mfg_date' => $mfg, 'exp_date' => $exp, 'batch_code' => $batchCode]);
            $changed++;

            ActivityLogger::log('TraceLog', 'trace_log_updated', $log, [
                'trace_code'     => strtoupper($log->trace_code),
                'updated_by'     => $userId,
                'old_mfg_date'   => $oldMfg,
                'new_mfg_date'   => $mfg,
                'old_exp_date'   => $oldExp,
                'new_exp_date'   => $exp,
                'old_batch_code' => $oldBatchCode,
                'new_batch_code' => $batchCode,
            ], LogLevel::Warning, 'Cập nhật NSX/HSD khi in lại tem ' . strtoupper($log->trace_code));
        }

        return $changed;
    }

    public static function batchCodeFor(?string $mfgDate, ?string $expDate, array $data): ?string
    {
        $mfg = self::normalize($mfgDate);
        $exp = self::normalize($expDate);

        if ($mfg === self::normalize($data['mfg_date'] ?? null) && $exp === self::normalize($data['exp_date'] ?? null)) {
            return trim((string) ($data['batch_code'] ?? '')) ?: null;
        }

        return $mfg && $exp
            ? 'LOT-' . Carbon::parse($mfg)->format('dmy') . '-' . Carbon::parse($exp)->format('dmy')
            : null;
    }

    private static function normalize(?string $date): ?string
    {
        return filled($date) ? Carbon::parse($date)->toDateString() : null;
    }
}
