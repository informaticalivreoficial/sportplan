<?php

namespace Tests\Feature;

use App\Livewire\Admin\AnalyticsDashboard;
use Carbon\Carbon;
use Livewire\Livewire;
use Spatie\Analytics\Facades\Analytics;
use Tests\TestCase;

class AnalyticsDashboardTest extends TestCase
{
    public function test_component_loads_ga4_data(): void
    {
        $this->fakeAnalytics();

        Livewire::test(AnalyticsDashboard::class)
            ->assertSet('totalUsers', 15)
            ->assertSet('totalViews', 45)
            ->assertSet('newUsers', 8)
            ->assertSet('returningUsers', 7)
            ->assertSet('bestDayViews', 30)
            ->assertSee('Google Analytics')
            ->assertSee('Página inicial')
            ->assertSee('google.com');
    }

    public function test_component_only_accepts_supported_periods(): void
    {
        $this->fakeAnalytics();

        Livewire::test(AnalyticsDashboard::class)
            ->call('setDays', 7)
            ->assertSet('days', 7)
            ->call('setDays', 15)
            ->assertSet('days', 7);
    }

    private function fakeAnalytics(): void
    {
        Analytics::shouldReceive('fetchTotalVisitorsAndPageViews')->andReturn(collect([
            ['date' => Carbon::parse('2026-12-01'), 'activeUsers' => 5, 'screenPageViews' => 15],
            ['date' => Carbon::parse('2026-12-02'), 'activeUsers' => 10, 'screenPageViews' => 30],
        ]));

        Analytics::shouldReceive('fetchUserTypes')->andReturn(collect([
            ['newVsReturning' => 'new', 'activeUsers' => 8],
            ['newVsReturning' => 'returning', 'activeUsers' => 7],
        ]));

        Analytics::shouldReceive('fetchMostVisitedPages')->andReturn(collect([
            ['pageTitle' => 'Página inicial', 'fullPageUrl' => 'https://sportplan.test/', 'screenPageViews' => 40],
        ]));

        Analytics::shouldReceive('fetchTopReferrers')->andReturn(collect([
            ['pageReferrer' => 'https://www.google.com/search', 'screenPageViews' => 20],
        ]));

        Analytics::shouldReceive('fetchTopBrowsers')->andReturn(collect([
            ['browser' => 'Chrome', 'screenPageViews' => 30],
        ]));

        Analytics::shouldReceive('fetchTopCountries')->andReturn(collect([
            ['country' => 'Brazil', 'screenPageViews' => 30],
        ]));

        Analytics::shouldReceive('fetchTopOperatingSystems')->andReturn(collect([
            ['operatingSystem' => 'Android', 'screenPageViews' => 20],
        ]));
    }
}
