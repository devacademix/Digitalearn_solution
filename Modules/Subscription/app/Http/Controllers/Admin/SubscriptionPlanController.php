<?php

namespace Modules\Subscription\app\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\DB;
use Modules\Subscription\app\Http\Requests\SubscriptionPlanRequest;
use Modules\Subscription\app\Models\SubscriptionFeature;
use Modules\Subscription\app\Models\SubscriptionPlan;

class SubscriptionPlanController extends Controller
{
    public function index()
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        Paginator::useBootstrap();
        $plans = SubscriptionPlan::withCount('features')->orderBy('sort_order')->latest('id')->paginate(20);

        return view('subscription::plans.index', compact('plans'));
    }

    public function create()
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $features = SubscriptionFeature::where('is_active', 1)->orderBy('sort_order')->get();

        return view('subscription::plans.create', compact('features'));
    }

    public function store(SubscriptionPlanRequest $request): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        DB::transaction(function () use ($request) {
            $plan = SubscriptionPlan::create($this->extractPlanData($request->validated()));
            $this->syncPlanFeatures($plan, $request->validated('features', []));
        });

        return redirect()->route('admin.subscription-plans.index')->with(['messege' => __('Created successfully'), 'alert-type' => 'success']);
    }

    public function edit($id)
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $plan = SubscriptionPlan::with('features')->findOrFail($id);
        $features = SubscriptionFeature::orderBy('sort_order')->get();

        $assigned = $plan->features->keyBy('id')->map(function ($feature) {
            return [
                'is_enabled' => (int) $feature->pivot->is_enabled,
                'is_unlimited' => (int) $feature->pivot->is_unlimited,
                'limit_value' => $feature->pivot->limit_value,
            ];
        });

        return view('subscription::plans.edit', compact('plan', 'features', 'assigned'));
    }

    public function update(SubscriptionPlanRequest $request, $id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $plan = SubscriptionPlan::findOrFail($id);

        DB::transaction(function () use ($plan, $request) {
            $plan->update($this->extractPlanData($request->validated()));
            $this->syncPlanFeatures($plan, $request->validated('features', []));
        });

        return redirect()->route('admin.subscription-plans.index')->with(['messege' => __('Updated successfully'), 'alert-type' => 'success']);
    }

    public function destroy($id): RedirectResponse
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $plan = SubscriptionPlan::findOrFail($id);
        $plan->features()->detach();
        $plan->delete();

        return redirect()->route('admin.subscription-plans.index')->with(['messege' => __('Deleted successfully'), 'alert-type' => 'success']);
    }

    public function statusUpdate($id)
    {
        checkAdminHasPermissionAndThrowException('subscription.management');

        $plan = SubscriptionPlan::findOrFail($id);
        $plan->update(['is_active' => !$plan->is_active]);

        return response()->json([
            'success' => true,
            'message' => __('Updated Successfully'),
        ]);
    }

    private function extractPlanData(array $data): array
    {
        return [
            'name' => $data['name'],
            'slug' => $data['slug'],
            'description' => $data['description'] ?? null,
            'monthly_price' => $data['monthly_price'],
            'yearly_price' => $data['yearly_price'] ?? null,
            'currency_code' => $data['currency_code'],
            'trial_days' => $data['trial_days'] ?? 0,
            'sort_order' => $data['sort_order'] ?? 0,
            'color' => $data['color'] ?? null,
            'badge_text' => $data['badge_text'] ?? null,
            'is_active' => $data['is_active'],
            'is_popular' => $data['is_popular'],
        ];
    }

    private function syncPlanFeatures(SubscriptionPlan $plan, array $features): void
    {
        $syncPayload = [];

        foreach ($features as $feature) {
            if (!isset($feature['id'])) {
                continue;
            }

            $syncPayload[(int) $feature['id']] = [
                'is_enabled' => (int) ($feature['is_enabled'] ?? 0),
                'is_unlimited' => (int) ($feature['is_unlimited'] ?? 0),
                'limit_value' => $feature['limit_value'] ?? null,
            ];
        }

        $plan->features()->sync($syncPayload);
    }
}
