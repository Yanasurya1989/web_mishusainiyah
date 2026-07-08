<?php

namespace App\Http\Controllers;

use App\Models\SectionSetting;
use Illuminate\Http\Request;

class SectionSettingController extends Controller
{
    public function index()
    {
        $sections = SectionSetting::orderBy('order')->get();

        return view(
            'backend.section-settings.index',
            compact('sections')
        );
    }

    public function updateOrder(Request $request)
    {

        foreach ($request->sections as $section) {

            SectionSetting::where('id', $section['id'])
                ->update([
                    'order' => $section['order']
                ]);
        }

        return response()->json([
            'success' => true
        ]);
    }

    public function toggle(SectionSetting $section)
    {

        $section->update([

            'is_active' => !$section->is_active

        ]);

        return response()->json([
            'success' => true
        ]);
    }
}
