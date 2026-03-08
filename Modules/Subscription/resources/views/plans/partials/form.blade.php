<div class="row">
    <div class="form-group col-md-4">
        <label>{{ __('Plan Name') }} <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $plan?->name) }}">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Slug') }} <span class="text-danger">*</span></label>
        <input type="text" name="slug" class="form-control" value="{{ old('slug', $plan?->slug) }}" placeholder="career-accelerator">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Currency Code') }} <span class="text-danger">*</span></label>
        <input type="text" name="currency_code" class="form-control" value="{{ old('currency_code', $plan?->currency_code ?? 'USD') }}">
    </div>

    <div class="form-group col-md-4">
        <label>{{ __('Monthly Price') }} <span class="text-danger">*</span></label>
        <input type="number" step="0.01" min="0" name="monthly_price" class="form-control" value="{{ old('monthly_price', $plan?->monthly_price ?? 0) }}">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Yearly Price') }}</label>
        <input type="number" step="0.01" min="0" name="yearly_price" class="form-control" value="{{ old('yearly_price', $plan?->yearly_price) }}">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Trial Days') }}</label>
        <input type="number" min="0" name="trial_days" class="form-control" value="{{ old('trial_days', $plan?->trial_days ?? 0) }}">
    </div>

    <div class="form-group col-md-4">
        <label>{{ __('Color') }}</label>
        <input type="text" name="color" class="form-control" value="{{ old('color', $plan?->color) }}" placeholder="#5d51e5">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Badge Text') }}</label>
        <input type="text" name="badge_text" class="form-control" value="{{ old('badge_text', $plan?->badge_text) }}" placeholder="Most Popular">
    </div>
    <div class="form-group col-md-4">
        <label>{{ __('Sort Order') }}</label>
        <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $plan?->sort_order ?? 0) }}">
    </div>

    <div class="form-group col-md-6">
        <label>{{ __('Status') }}</label>
        <select class="form-control" name="is_active">
            <option value="1" {{ old('is_active', $plan?->is_active ?? 1) == 1 ? 'selected' : '' }}>{{ __('Active') }}</option>
            <option value="0" {{ old('is_active', $plan?->is_active ?? 1) == 0 ? 'selected' : '' }}>{{ __('Inactive') }}</option>
        </select>
    </div>
    <div class="form-group col-md-6">
        <label>{{ __('Popular Plan') }}</label>
        <select class="form-control" name="is_popular">
            <option value="1" {{ old('is_popular', $plan?->is_popular ?? 0) == 1 ? 'selected' : '' }}>{{ __('Yes') }}</option>
            <option value="0" {{ old('is_popular', $plan?->is_popular ?? 0) == 0 ? 'selected' : '' }}>{{ __('No') }}</option>
        </select>
    </div>

    <div class="form-group col-md-12">
        <label>{{ __('Description') }}</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $plan?->description) }}</textarea>
    </div>

    <div class="form-group col-md-12">
        <h6 class="mb-3">{{ __('Plan Features') }}</h6>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>{{ __('Feature') }}</th>
                        <th>{{ __('Enable') }}</th>
                        <th>{{ __('Unlimited') }}</th>
                        <th>{{ __('Limit Value') }}</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($features as $index => $feature)
                        @php
                            $oldFeature = old('features.' . $index);
                            $assignedFeature = $assigned->get($feature->id);
                            $isEnabled = data_get($oldFeature, 'is_enabled', data_get($assignedFeature, 'is_enabled', 0));
                            $isUnlimited = data_get($oldFeature, 'is_unlimited', data_get($assignedFeature, 'is_unlimited', 0));
                            $limitValue = data_get($oldFeature, 'limit_value', data_get($assignedFeature, 'limit_value', $feature->default_limit));
                        @endphp
                        <tr>
                            <td>
                                <strong>{{ $feature->name }}</strong>
                                <br>
                                <small><code>{{ $feature->code }}</code></small>
                                <input type="hidden" name="features[{{ $index }}][id]" value="{{ $feature->id }}">
                            </td>
                            <td>
                                <input type="hidden" name="features[{{ $index }}][is_enabled]" value="0">
                                <input type="checkbox" name="features[{{ $index }}][is_enabled]" value="1" {{ (int)$isEnabled === 1 ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="hidden" name="features[{{ $index }}][is_unlimited]" value="0">
                                <input type="checkbox" name="features[{{ $index }}][is_unlimited]" value="1" {{ (int)$isUnlimited === 1 ? 'checked' : '' }}>
                            </td>
                            <td>
                                <input type="number" min="0" class="form-control" name="features[{{ $index }}][limit_value]" value="{{ $limitValue }}">
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center">{{ __('No features found. Create features first.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
<a href="{{ route('admin.subscription-plans.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
