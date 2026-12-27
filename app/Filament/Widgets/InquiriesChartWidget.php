<?php

namespace App\Filament\Widgets;

use App\Models\Inquiry;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Carbon;

class InquiriesChartWidget extends ChartWidget
{
    protected ?string $heading = 'Grafik Tren Pesan Masuk Klien';

    protected static ?int $sort = 2;

    protected int | string | array $columnSpan = 'full';

    protected function getData(): array
    {
        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);

        $monthlyCounts = Inquiry::where('created_at', '>=', $startMonth)
            ->get(['created_at'])
            ->groupBy(fn (Inquiry $inquiry): string => $inquiry->created_at->format('Y-m'))
            ->map->count();

        $months = collect(range(5, 0))->map(function (int $i) use ($monthlyCounts): array {
            $date = Carbon::now()->startOfMonth()->subMonths($i);

            return [
                'label' => $date->format('M Y'),
                'count' => $monthlyCounts->get($date->format('Y-m'), 0),
            ];
        });

        return [
            'datasets' => [
                [
                    'label' => 'Jumlah Inquiry Klien',
                    'data' => $months->pluck('count')->toArray(),
                    'fill' => 'start',
                    'borderColor' => '#00D1FF',
                    'backgroundColor' => 'rgba(0, 209, 255, 0.15)',
                ],
            ],
            'labels' => $months->pluck('label')->toArray(),
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
