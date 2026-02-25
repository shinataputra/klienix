<?php

namespace App\Services;

use App\Models\OrderFeature;
use App\Models\Package;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class PackageEngineService
{
    public function resolve(array $featureIds, bool $hostingRequired, Carbon $deadline): array
    {
        $selected = OrderFeature::query()
            ->where('is_active', true)
            ->whereIn('id', $featureIds)
            ->get();

        if ($hostingRequired) {
            $hostingFeature = OrderFeature::query()
                ->where('feature_key', 'hosting')
                ->where('is_active', true)
                ->first();

            if ($hostingFeature && ! $selected->contains('id', $hostingFeature->id)) {
                $selected->push($hostingFeature);
            }
        }

        if ($deadline->isToday()) {
            $deadlineFeature = OrderFeature::query()
                ->where('feature_key', 'deadline_today')
                ->where('is_active', true)
                ->first();

            if ($deadlineFeature && ! $selected->contains('id', $deadlineFeature->id)) {
                $selected->push($deadlineFeature);
            }
        }

        $totalPoints = (int) $selected->sum('points');
        $package = $this->findPackage($totalPoints);

        return [
            'total_points' => $totalPoints,
            'package' => $package,
            'features' => $selected->values(),
        ];
    }

    private function findPackage(int $points): Package
    {
        $package = Package::query()
            ->where('min_points', '<=', $points)
            ->where(fn ($q) => $q->whereNull('max_points')->orWhere('max_points', '>=', $points))
            ->orderBy('min_points')
            ->first();

        if ($package) {
            return $package;
        }

        return Package::query()->orderByDesc('min_points')->firstOrFail();
    }

    public function checklistFeatures(): Collection
    {
        return OrderFeature::query()
            ->where('is_active', true)
            ->where('is_auto', false)
            ->orderBy('id')
            ->get();
    }
}
