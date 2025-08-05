<?php

namespace App\Helpers;

use App\Models\Models\SiteSetting;
use Illuminate\Support\Facades\Cache;

class SiteSettingsHelper
{
    private static $settings = null;

    public static function get($key, $default = null)
    {
        if (self::$settings === null) {
            self::$settings = Cache::remember('site_settings', 3600, function () {
                return SiteSetting::all()->pluck('value', 'key')->toArray();
            });
        }

        return self::$settings[$key] ?? $default;
    }

    public static function getAll()
    {
        if (self::$settings === null) {
            self::$settings = Cache::remember('site_settings', 3600, function () {
                return SiteSetting::all()->pluck('value', 'key')->toArray();
            });
        }

        return self::$settings;
    }

    public static function clearCache()
    {
        Cache::forget('site_settings');
        self::$settings = null;
    }

    public static function set($key, $value)
    {
        SiteSetting::updateOrCreate(
            ['key' => $key],
            ['value' => $value]
        );
        
        self::clearCache();
    }

    public static function setMultiple($data)
    {
        foreach ($data as $key => $value) {
            self::set($key, $value);
        }
    }
} 