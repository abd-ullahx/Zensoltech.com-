<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Service;

class AdminServiceController extends Controller
{
    public function edit()
    {
        $service = Service::first();
        return view('admin.services.index', compact('service'));
    }

   /* private function save($data)
    {
        return Service::updateOrCreate(
            ['id' => 1],
            $data
        );
    } */
    private function save($data)
        {
            $service = Service::first();

            if ($service) {
                $service->update($data);
            } else {
                Service::create($data);
            }
        }

    // ================= DIGITAL MARKETING =================
    public function updateDigital(Request $request)
    {
        $validated = $request->validate([
            'hero_desc_digital' => 'required',
            'services_desc_digital' => 'required',
            'choose_desc_digital' => 'required',

            'card_desc_1' => 'required',
            'card_desc_2' => 'required',
            'card_desc_3' => 'required',
            'card_desc_4' => 'required',
            'card_desc_5' => 'required',
            'card_desc_6' => 'required',

            'review_desc_digital' => 'required',

            'review_title_1' => 'required',
            'review_subtitle_1' => 'required',
            'review_desc_1' => 'required',

            'review_title_2' => 'required',
            'review_subtitle_2' => 'required',
            'review_desc_2' => 'required',

            'review_title_3' => 'required',
            'review_subtitle_3' => 'required',
            'review_desc_3' => 'required',

            'cta_text' => 'required',

            'step_desc_1' => 'required',
            'step_desc_2' => 'required',
            'step_desc_3' => 'required',
            'step_desc_4' => 'required',
            'step_desc_5' => 'required',
        ]);

        $this->save($validated);

        return back()->with('success', 'Digital Marketing updated successfully!');
    }

    // ================= AI =================
    public function updateAI(Request $request)
    {
        $validated = $request->validate([
            'hero_desc_AI' => 'required',
            'services_desc_AI' => 'required',
            'choose_desc_AI' => 'required',

            'ai_card_desc_1' => 'required',
            'ai_card_desc_2' => 'required',
            'ai_card_desc_3' => 'required',
            'ai_card_desc_4' => 'required',
            'ai_card_desc_5' => 'required',
            'ai_card_desc_6' => 'required',

            'review_desc_AI' => 'required',

            'ai_review_title_1' => 'required',
            'ai_review_subtitle_1' => 'required',
            'ai_review_desc_1' => 'required',

            'ai_review_title_2' => 'required',
            'ai_review_subtitle_2' => 'required',
            'ai_review_desc_2' => 'required',

            'ai_review_title_3' => 'required',
            'ai_review_subtitle_3' => 'required',
            'ai_review_desc_3' => 'required',

            'ai_cta_text' => 'required',

            'ai_step_desc_1' => 'required',
            'ai_step_desc_2' => 'required',
            'ai_step_desc_3' => 'required',
        ]);

        $this->save($validated);

        return back()->with('success', 'AI Services updated successfully!');
    }

    // ================= SOFTWARE =================
    public function updateSoftware(Request $request)
    {
        $validated = $request->validate([
            'hero_desc_SD' => 'required',
            'services_desc_SD' => 'required',
            'choose_desc_SD' => 'required',

            'sd_card_desc_1' => 'required',
            'sd_card_desc_2' => 'required',
            'sd_card_desc_3' => 'required',
            'sd_card_desc_4' => 'required',
            'sd_card_desc_5' => 'required',
            'sd_card_desc_6' => 'required',

            'review_desc_SD' => 'required',

            'sd_review_title_1' => 'required',
            'sd_review_subtitle_1' => 'required',
            'sd_review_desc_1' => 'required',

            'sd_review_title_2' => 'required',
            'sd_review_subtitle_2' => 'required',
            'sd_review_desc_2' => 'required',

            'sd_review_title_3' => 'required',
            'sd_review_subtitle_3' => 'required',
            'sd_review_desc_3' => 'required',

            'sd_cta_text' => 'required',

            'sd_step_desc_1' => 'required',
            'sd_step_desc_2' => 'required',
            'sd_step_desc_3' => 'required',
            'sd_step_desc_4' => 'required',
            'sd_step_desc_5' => 'required',
        ]);

        $this->save($validated);

        return back()->with('success', 'Software Services updated successfully!');
    }
}