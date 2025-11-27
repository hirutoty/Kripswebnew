<?php

use App\Models\Setting;

if (!function_exists('setting')) {
    function setting($key, $default = null)
    {
        $setting = Setting::where('key', $key)->first();
        if ($setting) {
            return $setting->value;
        }
        return $default;
    }
}

if (!function_exists('format_rupiah')) {
    /**
     * Format a number to Indonesian Rupiah.
     *
     * @param int|float $number
     * @param string $prefix
     * @return string
     */
    function format_rupiah($number, $prefix = 'Rp ')
    {
        return $prefix . number_format($number, 0, ',', '.');
    }
}

if (! function_exists('add_notification')) {
    function add_notification($message, $type = 'info')
    {
        $notifications = session()->get('notifications', []);
        $newNotification = [
            'message' => $message,
            'type' => $type,
            'time' => now()
        ];
        $notifications[] = $newNotification;
        session()->put('notifications', $notifications);
        session()->flash('latest_notification', $newNotification);
    }
}