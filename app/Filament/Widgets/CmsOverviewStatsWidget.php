<?php

namespace App\Filament\Widgets;

use App\Models\Capability;
use App\Models\Inquiry;
use App\Models\Partner;
use App\Models\Project;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Carbon;

class CmsOverviewStatsWidget extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalInquiries = Inquiry::count();
        $unreadInquiries = Inquiry::where('is_read', false)->count();

        $startDate = Carbon::now()->subDays(6)->startOfDay();
        $dailyCounts = Inquiry::where('created_at', '>=', $startDate)
            ->get(['created_at'])
            ->groupBy(fn (Inquiry $inquiry): string => $inquiry->created_at->format('Y-m-d'))
            ->map->count();

        $inquiryChart = collect(range(6, 0))
            ->map(fn (int $daysAgo): int => $dailyCounts->get(Carbon::now()->subDays($daysAgo)->format('Y-m-d'), 0))
            ->all();

        $activePartners = Partner::where('is_active', true)->count();
        $totalProjects = Project::where('is_active', true)->count();
        $totalCapabilities = Capability::where('is_active', true)->count();

        return [
            Stat::make('Inbox Pesan Klien', $totalInquiries)
                ->description($unreadInquiries > 0 ? "{$unreadInquiries} pesan baru belum dibaca" : 'Semua pesan telah dibaca')
                ->descriptionIcon($unreadInquiries > 0 ? 'heroicon-m-envelope-open' : 'heroicon-m-check-badge')
                ->color($unreadInquiries > 0 ? 'warning' : 'success')
                ->chart($inquiryChart),

            Stat::make('Mitra Strategis Aktif', $activePartners)
                ->description('Mitra terhubung di ekosistem')
                ->descriptionIcon('heroicon-m-user-group')
                ->color('info'),

            Stat::make('Portofolio Proyek', $totalProjects)
                ->description('Proyek korporat dipublikasi')
                ->descriptionIcon('heroicon-m-briefcase')
                ->color('primary'),

            Stat::make('Kapabilitas AI Engine', $totalCapabilities)
                ->description('Modul AI & IoT aktif')
                ->descriptionIcon('heroicon-m-sparkles')
                ->color('success'),
        ];
    }
}
