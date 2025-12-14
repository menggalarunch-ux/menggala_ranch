<?php

namespace App\View\Composers;

use Illuminate\View\View;
use App\Models\Reservasi;
use App\Models\Ulasan;

class AdminNotificationComposer
{
    /**
     * Bind data to the view.
     *
     * @param  \Illuminate\View\View  $view
     * @return void
     */
    public function compose(View $view)
    {
        try {
            // Hitung jumlah reservasi baru yang statusnya paid dan belum dilihat admin
            $reservationNotificationCount = Reservasi::whereRaw('LOWER(Status) = ?', ['paid'])
                ->whereNull('admin_viewed_at')
                ->count();
        } catch (\Exception $e) {
            $reservationNotificationCount = 0;
        }
        
        try {
            // Hitung jumlah ulasan baru yang belum dilihat admin
            $ulasanNotificationCount = Ulasan::whereNull('admin_viewed_at')
                ->count();
        } catch (\Exception $e) {
            $ulasanNotificationCount = 0;
        }
        
        $view->with('reservationNotificationCount', $reservationNotificationCount ?? 0);
        $view->with('ulasanNotificationCount', $ulasanNotificationCount ?? 0);
    }
}

