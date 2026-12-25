<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dashboard\ServiceRequest;
use App\Models\Service;
use App\Models\Submission;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(Request $request): View
    {
        // Enquiries name the service in their category.
        $enquiries = Submission::where('type', 'contact')->whereNotNull('category')
            ->latest()->limit(5000)->get(['category', 'status', 'created_at'])
            ->groupBy(fn (Submission $s) => mb_strtolower($s->category));

        $services = Service::orderBy('sort')->oldest()->get()->each(function (Service $service) use ($enquiries) {
            $mine = $enquiries->get(mb_strtolower($service->title), collect());
            $service->setRelation('enquiries', $mine);
            $service->setRelation('recent', $mine->where('created_at', '>=', now()->subDays(30)));
        });

        return view('admin.services', [
            'services' => $services,
            'top' => $services->sortByDesc(fn (Service $s) => $s->recent->count())->first(fn (Service $s) => $s->recent->isNotEmpty()),
            'editing' => $request->has('new') ? new Service : $services->find($this->text($request, 'edit')),
        ]);
    }

    public function store(ServiceRequest $request): JsonResponse|RedirectResponse
    {
        $service = Service::create($request->validated());

        return $this->done($request, 'Service added', "{$service->title} added to the website.", route('admin.services'));
    }

    public function update(ServiceRequest $request, Service $service): JsonResponse|RedirectResponse
    {
        $service->update($request->validated());

        return $this->done($request, 'Service updated', "{$service->title} updated.", route('admin.services'));
    }

    /** The switch in the list. */
    public function toggle(Request $request, Service $service): JsonResponse|RedirectResponse
    {
        $service->update(['active' => ! $service->active]);

        return $this->done($request, $service->active ? 'Service is visible on the website' : 'Service hidden from the website');
    }

    public function destroy(Request $request, Service $service): JsonResponse|RedirectResponse
    {
        $service->delete();

        return $this->done($request, 'Service deleted');
    }
}
