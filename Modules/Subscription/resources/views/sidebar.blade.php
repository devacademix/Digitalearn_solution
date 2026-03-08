<li class="nav-item dropdown {{ isRoute('admin.subscription-plans.*') || isRoute('admin.subscription-features.*') ? 'active' : '' }}">
    <a href="#" class="nav-link has-dropdown"><i class="fas fa-layer-group"></i><span>{{ __('Subscriptions') }}</span></a>
    <ul class="dropdown-menu">
        <li class="{{ isRoute('admin.subscription-plans.*', 'active') }}">
            <a class="nav-link" href="{{ route('admin.subscription-plans.index') }}">{{ __('Plans') }}</a>
        </li>
        <li class="{{ isRoute('admin.subscription-features.*', 'active') }}">
            <a class="nav-link" href="{{ route('admin.subscription-features.index') }}">{{ __('Features') }}</a>
        </li>
    </ul>
</li>
