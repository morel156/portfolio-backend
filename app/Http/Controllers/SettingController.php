<?php

namespace App\Http\Controllers;

use App\Models\Setting;

class SettingController extends Controller
{
    /**
     * Return all site settings as a nested object: { group: { key: value } }.
     */
    public function index()
    {
        return response()->json(Setting::allGrouped());
    }
}
