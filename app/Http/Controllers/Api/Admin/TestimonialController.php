<?php

namespace App\Http\Controllers\Api\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class TestimonialController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Testimonial::orderBy('order')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('testimonials', 'public');
        }
        return response()->json(Testimonial::create($data), 201);
    }

    public function show(Testimonial $testimonial): JsonResponse
    {
        return response()->json($testimonial);
    }

    public function update(Request $request, Testimonial $testimonial): JsonResponse
    {
        $data = $this->validateData($request);
        if ($request->hasFile('photo')) {
            if ($testimonial->photo_path) {
                Storage::disk('public')->delete($testimonial->photo_path);
            }
            $data['photo_path'] = $request->file('photo')->store('testimonials', 'public');
        }
        $testimonial->update($data);
        return response()->json($testimonial->fresh());
    }

    public function destroy(Testimonial $testimonial): JsonResponse
    {
        if ($testimonial->photo_path) {
            Storage::disk('public')->delete($testimonial->photo_path);
        }
        $testimonial->delete();
        return response()->json(['ok' => true]);
    }

    private function validateData(Request $request): array
    {
        return $request->validate([
            'name'     => 'required|string|max:150',
            'role'     => 'nullable|string|max:200',
            'company'  => 'nullable|string|max:200',
            'quote_ar' => 'nullable|string|max:1200',
            'quote_en' => 'nullable|string|max:1200',
            'consent'  => 'nullable|boolean',
            'order'    => 'nullable|integer',
            'active'   => 'nullable|boolean',
            'photo'    => 'nullable|image|max:2048',
        ]);
    }
}
