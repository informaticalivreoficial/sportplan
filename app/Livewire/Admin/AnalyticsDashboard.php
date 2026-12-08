<?php

declare(strict_types=1);

namespace App\Livewire\Admin;

use Carbon\Carbon;
use Carbon\CarbonInterface;
use DateTimeInterface;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Collection;
use Livewire\Attributes\Url;
use Livewire\Component;
use Spatie\Analytics\Facades\Analytics;
use Spatie\Analytics\Period;
use Throwable;

class AnalyticsDashboard extends Component
{
    private const ALLOWED_DAYS = [7, 30, 90];

    #[Url(except: 30)]
    public int $days = 30;

    public string $propertyId = '';

    public ?string $error = null;

    public string $updatedAt = '';

    public int $totalUsers = 0;

    public int $totalViews = 0;

    public float $averageViews = 0.0;

    public int $bestDayViews = 0;

    public ?string $bestDayDate = null;

    public int $newUsers = 0;

    public int $returningUsers = 0;

    /** @var array<int, array{label: string, iso: string, users: int, views: int}> */
    public array $timeline = [];

    /** @var array{line: string, area: string, max: int, height: float, labels: array<int, string>} */
    public array $chart = [
        'line' => '',
        'area' => '',
        'max' => 1,
        'height' => 32.0,
        'labels' => [],
    ];

    /** @var array<int, array{label: string, url: string, value: int, percent: float}> */
    public array $topPages = [];

    /** @var array<int, array{label: string, value: int, percent: float}> */
    public array $topReferrers = [];

    /** @var array<int, array{label: string, value: int, percent: float}> */
    public array $browsers = [];

    /** @var array<int, array{label: string, value: int, percent: float}> */
    public array $countries = [];

    /** @var array<int, array{label: string, value: int, percent: float}> */
    public array $operatingSystems = [];

    public function mount(): void
    {
        if (! in_array($this->days, self::ALLOWED_DAYS, true)) {
            $this->days = 30;
        }

        $this->propertyId = (string) config('analytics.property_id');
        $this->load();
    }

    public function setDays(int $days): void
    {
        if (! in_array($days, self::ALLOWED_DAYS, true)) {
            return;
        }

        $this->days = $days;
        $this->load();
    }

    public function load(): void
    {
        $this->error = null;

        try {
            $period = Period::days($this->days);
            $daily = Analytics::fetchTotalVisitorsAndPageViews($period, max(31, $this->days + 1));

            $this->buildSummary($daily);
            $this->buildTimeline($daily);
            $this->buildUserTypes($period);

            $this->topPages = $this->mapPages(Analytics::fetchMostVisitedPages($period, 8));
            $this->topReferrers = $this->mapValues(Analytics::fetchTopReferrers($period, 6), 'pageReferrer', 'Acesso direto');
            $this->browsers = $this->mapValues(Analytics::fetchTopBrowsers($period, 5), 'browser');
            $this->countries = $this->mapValues(Analytics::fetchTopCountries($period, 5), 'country');
            $this->operatingSystems = $this->mapValues(Analytics::fetchTopOperatingSystems($period, 5), 'operatingSystem');

            $this->updatedAt = now()->format('d/m/Y H:i');
        } catch (Throwable $e) {
            report($e);

            $this->error = 'Não foi possível carregar os dados do Google Analytics (GA4). '
                .'Confira as credenciais e o property ID configurados no .env.';
            $this->resetAnalytics();
        }
    }

    public function render(): View
    {
        return view('livewire.admin.analytics-dashboard');
    }

    private function buildSummary(Collection $daily): void
    {
        $this->totalUsers = (int) $daily->sum(fn (array $row): int => (int) ($row['activeUsers'] ?? 0));
        $this->totalViews = (int) $daily->sum(fn (array $row): int => (int) ($row['screenPageViews'] ?? 0));
        $this->averageViews = $this->days > 0 ? round($this->totalViews / $this->days, 1) : 0.0;

        $best = $daily
            ->sortByDesc(fn (array $row): int => (int) ($row['screenPageViews'] ?? 0))
            ->first();

        if (is_array($best)) {
            $this->bestDayViews = (int) ($best['screenPageViews'] ?? 0);
            $this->bestDayDate = $this->formatDate($best['date'] ?? null, 'd/m/Y');
        }
    }

    private function buildTimeline(Collection $daily): void
    {
        $rows = $daily
            ->map(fn (array $row): array => [
                'label' => $this->formatDate($row['date'] ?? null, 'd/m'),
                'iso' => $this->formatDate($row['date'] ?? null, 'Y-m-d'),
                'users' => (int) ($row['activeUsers'] ?? 0),
                'views' => (int) ($row['screenPageViews'] ?? 0),
            ])
            ->sortBy('iso')
            ->values();

        $this->timeline = $rows->all();
        $this->buildChart($this->timeline);
    }

    /**
     * @param  array<int, array{label: string, iso: string, users: int, views: int}>  $timeline
     */
    private function buildChart(array $timeline): void
    {
        $height = 32.0;
        $padding = 2.0;
        $max = 1;

        foreach ($timeline as $row) {
            $max = max($max, (int) $row['views']);
        }

        $count = count($timeline);
        $points = [];

        foreach ($timeline as $index => $row) {
            $x = $count > 1 ? ($index * 100) / ($count - 1) : 50.0;
            $y = $height - $padding - (((int) $row['views'] / $max) * ($height - (2 * $padding)));
            $points[] = round($x, 2).','.round($y, 2);
        }

        $line = implode(' ', $points);
        $area = $points === []
            ? ''
            : '0,'.($height - $padding).' '.$line.' 100,'.($height - $padding);

        $labels = [];
        if ($count > 0) {
            $labels[] = $timeline[0]['label'];

            if ($count > 2) {
                $labels[] = $timeline[intdiv($count - 1, 2)]['label'];
            }

            if ($count > 1) {
                $labels[] = $timeline[$count - 1]['label'];
            }
        }

        $this->chart = [
            'line' => $line,
            'area' => $area,
            'max' => $max,
            'height' => $height,
            'labels' => $labels,
        ];
    }

    private function buildUserTypes(Period $period): void
    {
        $this->newUsers = 0;
        $this->returningUsers = 0;

        foreach (Analytics::fetchUserTypes($period) as $row) {
            $type = strtolower((string) ($row['newVsReturning'] ?? ''));
            $value = (int) ($row['activeUsers'] ?? 0);

            if ($type === 'new') {
                $this->newUsers = $value;
            } elseif ($type === 'returning') {
                $this->returningUsers = $value;
            }
        }
    }

    /**
     * @return array<int, array{label: string, url: string, value: int, percent: float}>
     */
    private function mapPages(Collection $rows): array
    {
        $items = $rows
            ->map(fn (array $row): array => [
                'label' => trim((string) ($row['pageTitle'] ?? '')) ?: '(sem título)',
                'url' => (string) ($row['fullPageUrl'] ?? ''),
                'value' => (int) ($row['screenPageViews'] ?? 0),
            ])
            ->values()
            ->all();

        return $this->withPercent($items);
    }

    /**
     * @return array<int, array{label: string, value: int, percent: float}>
     */
    private function mapValues(Collection $rows, string $key, string $emptyLabel = '—'): array
    {
        $items = $rows
            ->map(function (array $row) use ($key, $emptyLabel): array {
                $label = trim((string) ($row[$key] ?? ''));

                if ($label === '') {
                    $label = $emptyLabel;
                }

                if ($key === 'pageReferrer') {
                    $label = $this->formatReferrer($label);
                }

                return [
                    'label' => $label,
                    'value' => (int) ($row['screenPageViews'] ?? 0),
                ];
            })
            ->values()
            ->all();

        return $this->withPercent($items);
    }

    /**
     * @param  array<int, array{label: string, value: int}>  $items
     * @return array<int, array{label: string, value: int, percent: float}>
     */
    private function withPercent(array $items): array
    {
        $max = 1;

        foreach ($items as $item) {
            $max = max($max, (int) $item['value']);
        }

        return array_map(function (array $item) use ($max): array {
            $item['percent'] = round(((int) $item['value'] / $max) * 100, 1);

            return $item;
        }, $items);
    }

    private function formatReferrer(string $referrer): string
    {
        if ($referrer === '' || $referrer === '—' || $referrer === '(direct)') {
            return 'Acesso direto';
        }

        $host = parse_url($referrer, PHP_URL_HOST);

        if (! is_string($host) || $host === '') {
            return $referrer;
        }

        return preg_replace('/^www\./', '', $host) ?: $host;
    }

    private function formatDate(mixed $value, string $format): string
    {
        if ($value instanceof CarbonInterface) {
            return $value->format($format);
        }

        if ($value instanceof DateTimeInterface) {
            return Carbon::instance($value)->format($format);
        }

        if (is_string($value) && $value !== '') {
            try {
                return Carbon::parse($value)->format($format);
            } catch (Throwable) {
                return $value;
            }
        }

        return '';
    }

    private function resetAnalytics(): void
    {
        $this->totalUsers = 0;
        $this->totalViews = 0;
        $this->averageViews = 0.0;
        $this->bestDayViews = 0;
        $this->bestDayDate = null;
        $this->newUsers = 0;
        $this->returningUsers = 0;
        $this->timeline = [];
        $this->chart = [
            'line' => '',
            'area' => '',
            'max' => 1,
            'height' => 32.0,
            'labels' => [],
        ];
        $this->topPages = [];
        $this->topReferrers = [];
        $this->browsers = [];
        $this->countries = [];
        $this->operatingSystems = [];
    }
}
