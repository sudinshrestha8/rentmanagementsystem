<?php

namespace App\Http\Controllers;

use App\Enums\PropertyStatus;
use App\Enums\PropertyType;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Models\Property;
use App\Services\PropertyService;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Throwable;

class PropertyController extends Controller
{
    use AuthorizesRequests;

    public function __construct(
        private readonly PropertyService $properties,
    ) {}

    public function index(Request $request): View
    {
        $this->authorize('viewAny', Property::class);

        $filters = [
            'search' => $request->string('search')->trim()->toString() ?: null,
            'status' => $request->string('status')->toString() ?: null,
            'type' => $request->string('type')->toString() ?: null,
            'sort' => $request->string('sort')->toString() ?: 'newest',
            'trashed' => $request->boolean('trashed'),
        ];

        $properties = $this->properties->list($request->user(), $filters);
        $summary = $this->properties->summary($request->user());

        return view('properties.index', [
            'properties' => $properties,
            'summary' => $summary,
            'filters' => $filters,
            'types' => PropertyType::options(),
            'statuses' => PropertyStatus::options(),
        ]);
    }

    public function create(): View
    {
        $this->authorize('create', Property::class);

        return view('properties.create', [
            'types' => PropertyType::options(),
            'statuses' => PropertyStatus::options(),
        ]);
    }

    public function store(StorePropertyRequest $request): RedirectResponse
    {
        $this->authorize('create', Property::class);

        try {
            $property = $this->properties->create(
                $request->user(),
                $request->validated(),
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'We could not create this property. Please try again.');
        }

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property created successfully.');
    }

    public function show(Request $request, int $property): View
    {
        // Resolve only within the actor's ownership scope (404 for foreign IDs).
        $model = $this->properties->findForUser($property, $request->user());

        $this->authorize('view', $model);

        return view('properties.show', [
            'property' => $model,
        ]);
    }

    public function edit(Request $request, int $property): View
    {
        $model = $this->properties->findForUser($property, $request->user());

        $this->authorize('update', $model);

        return view('properties.edit', [
            'property' => $model,
            'types' => PropertyType::options(),
            'statuses' => PropertyStatus::options(),
        ]);
    }

    public function update(UpdatePropertyRequest $request, int $property): RedirectResponse
    {
        $model = $this->properties->findForUser($property, $request->user());

        $this->authorize('update', $model);

        try {
            $model = $this->properties->update(
                $model,
                $request->user(),
                $request->validated(),
            );
        } catch (Throwable $e) {
            report($e);

            return back()
                ->withInput()
                ->with('error', 'We could not update this property. Please try again.');
        }

        return redirect()
            ->route('properties.show', $model)
            ->with('success', 'Property updated successfully.');
    }

    public function destroy(Request $request, int $property): RedirectResponse
    {
        $model = $this->properties->findForUser($property, $request->user());

        $this->authorize('delete', $model);

        try {
            $this->properties->delete($model, $request->user());
        } catch (Throwable $e) {
            report($e);

            return back()->with('error', 'We could not delete this property. Please try again.');
        }

        return redirect()
            ->route('properties.index')
            ->with('success', 'Property moved to trash.');
    }

    public function restore(Request $request, int $property): RedirectResponse
    {
        $trashed = Property::onlyTrashed()->findOrFail($property);

        // Ownership check before mutating — repository also scopes for non-admins.
        if (! $request->user()->isAdmin() && ! $trashed->isOwnedBy($request->user())) {
            abort(404);
        }

        $this->authorize('restore', $trashed);

        try {
            $restored = $this->properties->restore($property, $request->user());
        } catch (Throwable $e) {
            if ($e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException) {
                throw $e;
            }

            report($e);

            return back()->with('error', 'We could not restore this property. Please try again.');
        }

        return redirect()
            ->route('properties.show', $restored)
            ->with('success', 'Property restored successfully.');
    }
}
