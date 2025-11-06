<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\BlogSetting;

class BlogSettingsController extends Controller
{
    public function edit()
    {
        $settings = BlogSetting::first();
        if (!$settings) {
            $settings = BlogSetting::create([
                'categories' => [],
                'trending' => [],
                'authors' => [],
            ]);
        }
        return view('blog.settings', compact('settings'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'categories' => ['nullable','string'],
            'trending' => ['nullable','string'],
            'authors' => ['nullable','string'],
        ]);

        $settings = BlogSetting::first();
        if (!$settings) {
            $settings = new BlogSetting();
        }

        $settings->categories = self::toArray($data['categories'] ?? '');
        $settings->trending = self::toArray($data['trending'] ?? '');
        $settings->authors = self::toArray($data['authors'] ?? '');
        $settings->save();

        return redirect()->route('blog.settings.edit')->with('success', 'Pengaturan blog diperbarui.');
    }

    private static function toArray(string $input): array
    {
        return collect(preg_split('/\s*,\s*/', trim($input)))
            ->filter(fn($v) => $v !== '')
            ->values()
            ->all();
    }
}