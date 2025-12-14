<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Admin;
use App\View\Composers\AdminNotificationComposer;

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
        // Share admin data to all admin views
        View::composer([
            'admin-dashboard',
            'admin-kelola-reservasi',
            'admin-kelola-customer',
            'admin-kelola-ulasan',
            'admin-kelola-paket',
            'admin-settings',
            'admin-detail-pesanan',
            'admin-form-paket'
        ], function ($view) {
            $adminId = session('user_id');
            $admin = null;
            
            if ($adminId && session('user_type') === 'admin') {
                $admin = Admin::find($adminId);
            }
            
            $view->with('currentAdmin', $admin);
        });

        // Share notification count to all admin views
        View::composer([
            'admin-dashboard',
            'admin-kelola-reservasi',
            'admin-kelola-customer',
            'admin-kelola-ulasan',
            'admin-kelola-paket',
            'admin-settings',
            'admin-detail-pesanan',
            'admin-form-paket'
        ], AdminNotificationComposer::class);
    }
}
