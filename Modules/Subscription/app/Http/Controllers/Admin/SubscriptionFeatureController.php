<?php

namespace Modules\Subscription\app\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Modules\Subscription\app\Http\Requests\SubscriptionFeatureRequest;
use Modules\Subscription\app\Models\SubscriptionFeature;

class SubscriptionFeatureController extends Controller
{
    public function index()
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        Paginator::useBootstrap();
        $features = SubscriptionFeature::orderBy('sort_order')->latest('id')->paginate(20);

        return view('subscription::features.index', compact('features'));
    }

    public function create()
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        return view('subscription::features.create');
    }

    public function store(SubscriptionFeatureRequest $request): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        SubscriptionFeature::create($request->validated());

        return redirect()->route('admin.subscription-features.index')->with(['messege' => __('Created successfully'), 'alert-type' => 'success']);
    }

    public function edit($id)
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $feature = SubscriptionFeature::findOrFail($id);

        return view('subscription::features.edit', compact('feature'));
    }

    public function update(SubscriptionFeatureRequest $request, $id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $feature = SubscriptionFeature::findOrFail($id);
        $feature->update($request->validated());

        return redirect()->route('admin.subscription-features.index')->with(['messege' => __('Updated successfully'), 'alert-type' => 'success']);
    }

    public function destroy($id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $feature = SubscriptionFeature::findOrFail($id);
        $feature->delete();

        return redirect()->route('admin.subscription-features.index')->with(['messege' => __('Deleted successfully'), 'alert-type' => 'success']);
    }

    public function statusUpdate($id)
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $feature = SubscriptionFeature::findOrFail($id);
        $feature->update(['is_active' => !$feature->is_active]);

        return response()->json([
            'success' => true,
            'message' => __('Updated Successfully'),
        ]);
    }
}
