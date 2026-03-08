@extends('admin.master_layout')
@section('title')
    <title>{{ __('Subscription Features') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Subscription Features') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Subscription Features') }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>{{ __('All Features') }}</h4>
                        <a href="{{ route('admin.subscription-features.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('Add New') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('SN') }}</th>
                                        <th>{{ __('Name') }}</th>
                                        <th>{{ __('Code') }}</th>
                                        <th>{{ __('Default Limit') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($features as $feature)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>{{ $feature->name }}</td>
                                            <td><code>{{ $feature->code }}</code></td>
                                            <td>{{ $feature->default_limit ?? __('Unlimited') }}</td>
                                            <td>
                                                <input onchange="changeStatus({{ $feature->id }})" type="checkbox" {{ $feature->is_active ? 'checked' : '' }} data-toggle="toggle" data-on="{{ __('Active') }}" data-off="{{ __('Inactive') }}" data-onstyle="success" data-offstyle="danger">
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.subscription-features.edit', $feature->id) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                <a href="javascript:;" data-toggle="modal" data-target="#deleteModal" class="btn btn-danger btn-sm" onclick="deleteData({{ $feature->id }})"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <x-empty-table :name="__('Feature')" route="admin.subscription-features.create" create="yes" :message="__('No data found!')" colspan="6"></x-empty-table>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="float-right">{{ $features->links() }}</div>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <x-admin.delete-modal />
@endsection

@push('js')
<script>
    "use strict";

    function deleteData(id) {
        $("#deleteForm").attr("action", "{{ url('/admin/subscription-features') }}" + "/" + id);
    }

    function changeStatus(id) {
        $.ajax({
            type: "put",
            data: {
                _token: '{{ csrf_token() }}',
            },
            url: "{{ url('/admin/subscription-features/status-update') }}" + "/" + id,
            success: function(response) {
                if (response.success) {
                    toastr.success(response.message);
                } else {
                    toastr.warning(response.message);
                }
            },
            error: function() {
                toastr.error("{{ __('Unable to update status') }}");
            }
        });
    }
</script>
@endpush
