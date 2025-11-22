<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::orderBy('order')->orderBy('name')->paginate(12);
        return view('services.admin.index', compact('services'));
    }

    public function create()
    {
        return view('services.admin.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:services,slug'],
            'icon' => ['nullable','string','max:20'],
            'short_desc' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'features_text' => ['nullable','string'],
            'category' => ['nullable','string','max:50'],
            'order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
        ]);

        $service = new Service();
        $service->name = $data['name'];
        $service->slug = $data['slug'] ?? Str::slug($data['name']);
        $service->icon = $data['icon'] ?? null;
        $service->short_desc = $data['short_desc'] ?? null;
        $service->description = $data['description'] ?? null;
        $service->category = $data['category'] ?? null;
        $service->order = $data['order'] ?? 0;
        $service->is_active = (bool)($data['is_active'] ?? true);
        $service->features = self::parseFeatures($data['features_text'] ?? '');
        $service->save();
        return redirect()->route('services.index')->with('success','Service dibuat.');
    }

    public function edit(Service $service)
    {
        $features_text = is_array($service->features) ? implode("\n", $service->features) : '';
        return view('services.admin.edit', compact('service','features_text'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'name' => ['required','string','max:255'],
            'slug' => ['required','string','max:255','unique:services,slug,'.$service->id],
            'icon' => ['nullable','string','max:20'],
            'short_desc' => ['nullable','string','max:255'],
            'description' => ['nullable','string'],
            'features_text' => ['nullable','string'],
            'category' => ['nullable','string','max:50'],
            'order' => ['nullable','integer','min:0'],
            'is_active' => ['nullable','boolean'],
        ]);

        $service->name = $data['name'];
        $service->slug = $data['slug'];
        $service->icon = $data['icon'] ?? null;
        $service->short_desc = $data['short_desc'] ?? null;
        $service->description = $data['description'] ?? null;
        $service->category = $data['category'] ?? null;
        $service->order = $data['order'] ?? 0;
        $service->is_active = (bool)($data['is_active'] ?? false);
        $service->features = self::parseFeatures($data['features_text'] ?? '');
        $service->save();
        return redirect()->route('services.index')->with('success','Service diperbarui.');
    }

    public function destroy(Service $service)
    {
        $service->delete();
        return redirect()->route('services.index')->with('success','Service dihapus.');
    }

    private static function parseFeatures(string $text): array
    {
        $lines = preg_split('/\r?\n/', trim($text));
        $features = [];
        foreach ($lines as $line) {
            $clean = trim($line);
            if ($clean !== '') $features[] = $clean;
        }
        return $features;
    }
}