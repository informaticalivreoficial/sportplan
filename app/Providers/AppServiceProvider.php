<?php

namespace App\Providers;

use App\Models\Menu;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\URL;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        Schema::defaultStringLength(191);
        Blade::aliasComponent('admin.components.message', 'message');
        Paginator::useBootstrap();

        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        View::composer(['web.*', 'admin.*', 'adminlte::*', 'errors.*', 'errors::*'], function ($view) {
            try {
                $Links = \App\Models\Menu::whereNull('id_pai')
                    ->orderBy('created_at', 'DESC')
                    ->available()
                    ->get();

                $configuracoes = \App\Models\Configuracoes::find(1);
                
            } catch (\Throwable $e) {
                $Links = collect();
                $configuracoes = null;
                $gbGallery = collect();
                $newsletterForm = collect();
            }

            $view->with([
                'Links' => $Links,
                'configuracoes' => $configuracoes,
            ]);
        });
        
    }
}
