<?php

namespace App\Http\Controllers;

use App\Models\Setting;
use Illuminate\Http\Request;

class SettingController extends Controller
{
    public function index()
    {
        $settings = [
            'site_name' => Setting::get('site_name', 'Click Tracker'),
            'default_language' => Setting::get('default_language', 'zh_CN'),
        ];

        return view('settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'site_name' => 'required|string|max:255',
            'default_language' => 'required|in:zh_CN,en',
        ]);

        Setting::set('site_name', $request->site_name);
        Setting::set('default_language', $request->default_language);

        return back()->with('success', __('Settings updated successfully.'));
    }
}
