@extends('admin.master_layout')
@section('title')
    <title>{{ __('Subscription Plans') }}</title>
@endsection
@section('admin-content')
    <div class="main-content">
        <section class="section">
            <div class="section-header">
                <h1>{{ __('Subscription Plans') }}</h1>
                <div class="section-header-breadcrumb">
                    <div class="breadcrumb-item active"><a href="{{ route('admin.dashboard') }}">{{ __('Dashboard') }}</a></div>
                    <div class="breadcrumb-item">{{ __('Subscription Plans') }}</div>
                </div>
            </div>

            <div class="section-body">
                <div class="card">
                    <div class="card-header d-flex justify-content-between">
                        <h4>{{ __('All Plans') }}</h4>
                        <a href="{{ route('admin.subscription-plans.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> {{ __('Add New') }}</a>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>{{ __('SN') }}</th>
                                        <th>{{ __('Plan') }}</th>
                                        <th>{{ __('Monthly') }}</th>
                                        <th>{{ __('Yearly') }}</th>
                                        <th>{{ __('Features') }}</th>
                                        <th>{{ __('Status') }}</th>
                                        <th>{{ __('Action') }}</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($plans as $plan)
                                        <tr>
                                            <td>{{ $loop->iteration }}</td>
                                            <td>
                                                <strong>{{ $plan->name }}</strong>
                                                @if($plan->is_popular)
                                                    <span class="badge badge-primary ml-1">{{ __('Popular') }}</span>
                                                @endif
                                            </td>
                                            <td>{{ $plan->currency_code }} {{ number_format($plan->monthly_price, 2) }}</td>
                                            <td>{{ $plan->yearly_price !== null ? $plan->currency_code . ' ' . number_format($plan->yearly_price, 2) : '--' }}</td>
                                            <td>{{ $plan->features_count }}</td>
                                            <td>
                                                <input onchange="changeStatus({{ $plan->id }})" type="checkbox" {{ $plan->is_active ? 'checked' : '' }} data-toggle="toggle" data-on="{{ __('Active') }}" data-off="{{ __('Inactive') }}" data-onstyle="success" data-offstyle="danger">
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.subscription-plans.edit', $plan->id) }}" class="btn btn-primary btn-sm"><i class="fa fa-edit"></i></a>
                                                <a href="javascript:;" data-toggle="modal" data-target="#deleteModal" class="btn btn-danger btn-sm" onclick="deleteData({{ $plan->id }})"><i class="fa fa-trash"></i></a>
                                            </td>
                                        </tr>
                                    @empty
                                        <x-empty-table :name="__('Plan')" route="admin.subscription-plans.create" create="yes" :message="__('No data found!')" colspan="7"></x-empty-table>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                        <div class="float-right">{{ $plans->links() }}</div>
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
        $("#deleteForm").attr("action", "{{ url('/admin/subscription-plans') }}" + "/" + id);
    }

    function changeStatus(id) {
        $.ajax({
            type: "put",
            data: {
                _token: '{{ csrf_token() }}',
            },
            url: "{{ url('/admin/subscription-plans/status-update') }}" + "/" + id,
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
