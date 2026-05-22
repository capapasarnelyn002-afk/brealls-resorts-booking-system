<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Accommodation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccommodationController extends Controller
{
    public function index(): View
    {
        $accommodations = Accommodation::query()
            ->orderBy('type')
            ->orderBy('code')
            ->paginate(10);

        return view('admin.accommodations.index', compact('accommodations'));
    }

    public function create(): View
    {
        return view('admin.accommodations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validatedData($request);

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')
                ->store('accommodations', 'public');

            $validated['image'] = $imagePath;
        }

        Accommodation::create($validated);

        return redirect()
            ->route('admin.accommodations.index')
            ->with('success', 'Accommodation created successfully.');
    }

    public function show(Accommodation $accommodation): View
    {
        $accommodation->load('bookings.customer');

        return view('admin.accommodations.show', compact('accommodation'));
    }

    public function edit(Accommodation $accommodation): View
    {
        return view('admin.accommodations.edit', compact('accommodation'));
    }

    public function update(Request $request, Accommodation $accommodation): RedirectResponse
    {
        $validated = $this->validatedData($request, $accommodation);

        // IMAGE UPLOAD
        if ($request->hasFile('image')) {

            // DELETE OLD IMAGE
            if ($accommodation->image) {

                Storage::disk('public')
                    ->delete($accommodation->image);
            }

            // STORE NEW IMAGE
            $imagePath = $request->file('image')
                ->store('accommodations', 'public');

            $validated['image'] = $imagePath;
        }

        $accommodation->update($validated);

        return redirect()
            ->route('admin.accommodations.index')
            ->with('success', 'Accommodation updated successfully.');
    }

    public function destroy(Accommodation $accommodation): RedirectResponse
    {
        if ($accommodation->bookings()->exists()) {

            return back()->with(
                'error',
                'Cannot delete accommodation with existing booking records. Set it to unavailable instead.'
            );
        }

        // DELETE IMAGE
        if ($accommodation->image) {

            Storage::disk('public')
                ->delete($accommodation->image);
        }

        $accommodation->delete();

        return redirect()
            ->route('admin.accommodations.index')
            ->with('success', 'Accommodation deleted successfully.');
    }

    private function validatedData(
        Request $request,
        ?Accommodation $accommodation = null
    ): array {

        $validated = $request->validate([

            'code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('accommodations', 'code')
                    ->ignore($accommodation?->id),
            ],

            'type' => [
                'required',
                Rule::in(['room', 'cottage']),
            ],

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'capacity' => [
                'required',
                'integer',
                'min:1',
            ],

            'price_per_night' => [
                'required',
                'numeric',
                'min:0',
            ],

            'features' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                Rule::in([
                    'available',
                    'unavailable',
                    'maintenance'
                ]),
            ],

            // IMAGE VALIDATION
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,jfif',
                'max:2048',
            ],

        ]);

        // FEATURES ARRAY
        $validated['features'] = collect(
            explode(',', $validated['features'] ?? '')
        )
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values()
            ->all();

        return $validated;
    }
}