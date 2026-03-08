<div class="row">
    <div class="form-group col-md-6">
        <label>{{ __('Feature Name') }} <span class="text-danger">*</span></label>
        <input type="text" name="name" class="form-control" value="{{ old('name', $feature?->name) }}">
    </div>
    <div class="form-group col-md-6">
        <label>{{ __('Feature Code') }} <span class="text-danger">*</span></label>
        <input type="text" name="code" class="form-control" value="{{ old('code', $feature?->code) }}" placeholder="linkedin_optimization">
    </div>

    <div class="form-group col-md-6">
        <label>{{ __('Unit') }}</label>
        <input type="text" name="unit" class="form-control" value="{{ old('unit', $feature?->unit) }}" placeholder="sessions / month">
    </div>
    <div class="form-group col-md-6">
        <label>{{ __('Default Limit') }}</label>
        <input type="number" min="0" name="default_limit" class="form-control" value="{{ old('default_limit', $feature?->default_limit) }}">
    </div>

    <div class="form-group col-md-6">
        <label>{{ __('Sort Order') }}</label>
        <input type="number" min="0" name="sort_order" class="form-control" value="{{ old('sort_order', $feature?->sort_order ?? 0) }}">
    </div>

    <div class="form-group col-md-6">
        <label>{{ __('Status') }}</label>
        <select class="form-control" name="is_active">
            <option value="1" {{ old('is_active', $feature?->is_active ?? 1) == 1 ? 'selected' : '' }}>{{ __('Active') }}</option>
            <option value="0" {{ old('is_active', $feature?->is_active ?? 1) == 0 ? 'selected' : '' }}>{{ __('Inactive') }}</option>
        </select>
    </div>

    <div class="form-group col-md-12">
        <label>{{ __('Description') }}</label>
        <textarea name="description" class="form-control" rows="4">{{ old('description', $feature?->description) }}</textarea>
    </div>
</div>

<button type="submit" class="btn btn-primary">{{ __('Save') }}</button>
<a href="{{ route('admin.subscription-features.index') }}" class="btn btn-secondary">{{ __('Back') }}</a>
