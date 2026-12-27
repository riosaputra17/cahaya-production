<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faq;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json([
            'data' => Faq::orderBy('order')->orderBy('id')->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $maxOrder = (int) Faq::max('order');

        $faq = Faq::create([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'order' => $maxOrder + 1,
            'is_active' => $request->boolean('is_active', true),
        ]);

        return response()->json([
            'message' => 'Pertanyaan FAQ berhasil ditambahkan.',
            'data' => $faq,
        ], 201);
    }

    public function update(Request $request, Faq $faq): JsonResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'answer' => ['required', 'string', 'max:3000'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $faq->update([
            'question' => $validated['question'],
            'answer' => $validated['answer'],
            'is_active' => $request->has('is_active') ? $request->boolean('is_active') : $faq->is_active,
        ]);

        return response()->json([
            'message' => 'FAQ berhasil diperbarui.',
            'data' => $faq->fresh(),
        ]);
    }

    public function toggle(Faq $faq): JsonResponse
    {
        $faq->update(['is_active' => ! $faq->is_active]);

        return response()->json([
            'message' => $faq->is_active ? 'FAQ ditampilkan di website.' : 'FAQ disembunyikan dari website.',
            'data' => $faq,
        ]);
    }

    public function reorder(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'ids' => ['required', 'array'],
            'ids.*' => ['integer', 'exists:faqs,id'],
        ]);

        foreach ($validated['ids'] as $index => $id) {
            Faq::whereKey($id)->update(['order' => $index + 1]);
        }

        return response()->json(['message' => 'Urutan FAQ diperbarui.']);
    }

    public function destroy(Faq $faq): JsonResponse
    {
        $faq->delete();

        return response()->json(['message' => 'FAQ berhasil dihapus.']);
    }
}
