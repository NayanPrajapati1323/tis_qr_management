<li class="menu-divider">
    <span class="menu-title">{{ __('Dashboard') }}</span>
    <div class="devider_line"></div>
</li>

<!--- Dashboard --->
<li>
    <a class="menu {{ $request->routeIs('admin.dashboard.*') ? 'active' : '' }}"
        href="{{ route('admin.dashboard.index') }}">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/overview.svg') }}" alt="icon" loading="lazy" />
            {{ __('Overview') }}
        </span>
    </a>
</li>

@php
use Nwidart\Modules\Facades\Module;
@endphp
@php
$roleId = Auth::user()->role_id;
@endphp

@if($roleId == 1 || $roleId == 2 || $roleId == 3)
<li class="menu-divider">
    <span class="menu-title">{{ __('Product Management') }}</span>
    <div class="devider_line"></div>
</li>

<!--- Products--->
<li>
    <a class="menu {{ request()->routeIs('admin.product.*') ? 'active' : '' }}" data-bs-toggle="collapse"
        href="#productMenu">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/product.svg') }}" alt="icon" loading="lazy" />
            {{ __('Product Management') }}
        </span>
        <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
    </a>
    <div class="collapse dropdownMenuCollapse {{ request()->routeIs('admin.product.*') ? 'show' : '' }}"
        id="productMenu">
        <div class="listBar">
            <a href="{{ route('admin.product.index', 'view_type=grid') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.product.index') ? 'active' : '' }}">
                {{ __('List Of Products') }}
            </a>
            <a href="{{ route('admin.product.create') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.product.create') ? 'active' : '' }}">
                {{ __('Add New Product') }}
            </a>
        </div>
    </div>
</li>
@endif

@if (module_exists('purchase'))
@include('purchase::layouts.purchaseSidebar')
@endif


@php
$roleId = Auth::user()->role_id;
$isAdminCompany = Auth::user()->is_admin_company;
@endphp
@if(in_array($roleId, [1, 2]) || $isAdminCompany == 1)
<li class="menu-divider">
    <span class="menu-title">{{ __('User Management') }}</span>
    <div class="devider_line"></div>
</li>

<!--- User Management --->
<li>
    <a class="menu {{ request()->routeIs('admin.user-management.*', 'admin.manage-admin-user.*') ? 'active' : '' }}" data-bs-toggle="collapse"
        href="#userManagementMenu">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/customer.svg') }}" alt="icon" loading="lazy" />
            {{ __('User Management') }}
        </span>
        <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
    </a>
    <div class="collapse dropdownMenuCollapse {{ $request->routeIs('admin.user-management.*', 'admin.manage-admin-user.*') ? 'show' : '' }}"
        id="userManagementMenu">
        <div class="listBar">
            <a href="{{ route('admin.user-management.index') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.user-management.index') ? 'active' : '' }}">
                {{ __('All Users') }}
            </a>
            <a href="{{ route('admin.user-management.create') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.user-management.create') ? 'active' : '' }}">
                {{ __('Add New User') }}
            </a>

            {{-- Manage Admin Users --}}
            @if($roleId == 1 || $isAdminCompany == 1)
            <a href="{{ route('admin.manage-admin-user.index') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.manage-admin-user.*') ? 'active' : '' }}">
                {{ __('Manage Admin Users') }}
            </a>
            @endif
        </div>
    </div>
</li>
@endif

@if($roleId == 1 || $roleId == 2 || $roleId == 3)
<li class="menu-divider">
    <span class="menu-title">{{ __('Order Management') }}</span>
    <div class="devider_line"></div>
</li>

<!--- Payment Orders --->
<li>
    <a class="menu {{ request()->routeIs('admin.payment_orders.*') ? 'active' : '' }}" data-bs-toggle="collapse"
        href="#paymentOrderMenu">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/orders.svg') }}" alt="icon" loading="lazy" />
            {{ __('Payment Orders') }}
        </span>
        <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
    </a>
    <div class="collapse dropdownMenuCollapse {{ $request->routeIs('admin.payment_orders.*') ? 'show' : '' }}"
        id="paymentOrderMenu">
        <div class="listBar">
            <a href="{{ route('admin.payment_orders.index') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.payment_orders.index') ? 'active' : '' }}">
                {{ __('All Payment Orders') }}
            </a>
            <a href="{{ route('admin.payment_orders.create') }}"
                class="subMenu hasCount {{ request()->routeIs('admin.payment_orders.create') ? 'active' : '' }}">
                {{ __('Add New Payment Order') }}
            </a>
        </div>
    </div>
</li>
@endif


@if($roleId == 1 || $roleId == 2 || $roleId == 3)
    <!-- QR Management Section -->
    <li class="menu-divider">
        <span class="menu-title">{{ __('QR Management') }}</span>
        <div class="devider_line"></div>
    </li>

    <li>
        <a class="menu {{ request()->routeIs('admin.qr.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#qrMenu">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/attribute.svg') }}" alt="icon" loading="lazy" />
                {{ __('QR Code') }}
            </span>
            <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
        </a>
        <div class="collapse dropdownMenuCollapse {{ $request->routeIs('admin.qr.*') ? 'show' : '' }}" id="qrMenu">
            <div class="listBar">
                <a href="{{ route('admin.qr.index', 'view_type=grid') }}"
                    class="subMenu hasCount {{ request()->routeIs('admin.qr.index') ? 'active' : '' }}">
                    {{ __('List Of QR') }}
                </a>
                <a href="{{ route('admin.qr.create') }}"
                    class="subMenu hasCount {{ request()->routeIs('admin.qr.create') ? 'active' : '' }}">
                    {{ __('Add New QR') }}
                </a>
            </div>
        </div>
    </li>
@endif

@if($roleId == 1 || $roleId == 2 || $roleId == 3)
    <!-- Transfer / Sell QR Management Section -->
    <li class="menu-divider">
        <span class="menu-title">{{ __('Transfer QR') }}</span>
        <div class="devider_line"></div>
    </li>

    <li>
        <a class="menu {{ request()->routeIs('admin.qr_transfer.*') ? 'active' : '' }}" data-bs-toggle="collapse" href="#qrTransferMenu">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/arrow-export.svg') }}" alt="icon" loading="lazy" />
                {{ __('Transfer QR') }}
            </span>
            <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
        </a>
        <div class="collapse dropdownMenuCollapse {{ request()->routeIs('admin.qr_transfer.*') ? 'show' : '' }}" id="qrTransferMenu">
            <div class="listBar">
                <a href="{{ route('admin.qr_transfer.index') }}"
                    class="subMenu hasCount {{ request()->routeIs('admin.qr_transfer.index') ? 'active' : '' }}">
                    {{ __('History Of Transferred QR') }}
                </a>
                <a href="{{ route('admin.qr_transfer.create') }}"
                    class="subMenu hasCount {{ request()->routeIs('admin.qr_transfer.create') ? 'active' : '' }}">
                    {{ __('Transfer QR') }}
                </a>
            </div>
        </div>
    </li>
@endif

@php
    $roleId = Auth::user()->role_id;
    $isAdminCompany = Auth::user()->is_admin_company;
@endphp
@if(in_array($roleId, [1,2]) || $isAdminCompany == 1)
    <!-- System Settings Section -->
    <li class="menu-divider">
        <span class="menu-title">{{ __('System Settings') }}</span>
        <div class="devider_line"></div>
    </li>

    <li>
        <a class="menu {{ request()->routeIs('admin.system-settings.*', 'admin.referral.*', 'admin.subscription-plan.*') ? 'active' : '' }}" data-bs-toggle="collapse"
            href="#systemSettingsMenu">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/settings.svg') }}" alt="icon" loading="lazy" />
                {{ __('Settings') }}
            </span>
            <img src="{{ asset('assets/icons-admin/caret-down.svg') }}" alt="icon" class="downIcon">
        </a>
        <div class="collapse dropdownMenuCollapse {{ request()->routeIs('admin.system-settings.*', 'admin.language.*', 'admin.category.*', 'admin.subscription-plan.*', 'admin.referral.*') ? 'show' : '' }}"
            id="systemSettingsMenu">
            <div class="listBar">
                @if($roleId == 1 || $roleId == 2)
                <a href="{{ route('admin.language.index') }}"
                    class="subMenu {{ request()->routeIs('admin.language.index') ? 'active' : '' }}">
                    {{ __('Language') }}
                </a>
                @endif
                @if($roleId == 1 || $roleId == 2)
                    <a href="{{ route('admin.company.index') }}"
                        class="subMenu {{ request()->routeIs('admin.company.index') ? 'active' : '' }}">
                        {{ __('Company') }}
                    </a>
                @endif

                @if($roleId == 1 || $roleId == 2)
                <a href="{{ route('admin.category.index') }}"
                    class="subMenu {{ request()->routeIs('admin.category.index') ? 'active' : '' }}">
                    {{ __('Categories') }}
                </a>
                @endif

                <a href="{{ route('admin.subscription-plan.index') }}"
                    class="subMenu {{ request()->routeIs('admin.subscription-plan.index') ? 'active' : '' }}">
                    {{ __('Plans') }}
                </a>

                @if($roleId == 1 || $roleId == 2)
                    <a href="{{ route('admin.referral.index') }}"
                        class="subMenu {{ request()->routeIs('admin.referral.index') ? 'active' : '' }}">
                        {{ __('Referral Settings') }}
                    </a>
                @endif

                <a href="{{ route('admin.referral.rewards') }}"
                    class="subMenu {{ request()->routeIs('admin.referral.rewards') ? 'active' : '' }}">
                    {{ __('Referral Rewards') }}
                </a>
            </div>
        </div>
    </li>
    
    @endif

    {{-- Website Management: visible to role_id 1 & 2 admins --}}
    @if(in_array($roleId, [1, 2]))
    <li class="menu-divider">
        <span class="menu-title">{{ __('Website Management') }}</span>
        <div class="devider_line"></div>
    </li>
    <li>
        <a class="menu {{ request()->routeIs('admin.website.*') ? 'active' : '' }}"
            href="{{ route('admin.website.index') }}">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/overview.svg') }}" alt="icon" loading="lazy" />
                {{ __('User Websites') }}
            </span>
        </a>
    </li>
    @endif
    @if($roleId == 3)
    <li class="menu-divider">
        <span class="menu-title">{{ __('Plans') }}</span>
        <div class="devider_line"></div>
    </li>
    <li>
        <a class="menu {{ request()->routeIs('admin.subscription-plan.index') ? 'active' : '' }}" href="{{ route('admin.subscription-plan.index') }}">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/overview.svg') }}" alt="icon" loading="lazy" />
                {{ __('Plans') }}
            </span>
        </a>
    </li>
    @endif
    {{-- My Website Section for role_id 3 clients --}}
    @if($roleId == 3)
    <li class="menu-divider">
        <span class="menu-title">{{ __('My Website') }}</span>
        <div class="devider_line"></div>
    </li>
    <li>
        <a class="menu {{ request()->routeIs('admin.website.my') ? 'active' : '' }}"
            href="{{ route('admin.website.my') }}">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/overview.svg') }}" alt="icon" loading="lazy" />
                {{ __('My Website') }}
            </span>
        </a>
    </li>
    @php $myUser = Auth::user(); @endphp
    @if($myUser->username && $myUser->website_active)
    <li>
        <a class="menu" href="{{ route('user.landing', $myUser->username) }}" target="_blank">
            <span>
                <img class="menu-icon" src="{{ asset('assets/icons-admin/attribute.svg') }}" alt="icon" loading="lazy" />
                {{ __('Visit My Site') }} <i class="bi bi-box-arrow-up-right ms-1" style="font-size:0.7rem;"></i>
            </span>
        </a>
    </li>
    @endif
    @endif
<!-- Account Management Section -->
<li class="menu-divider mt-4">
    <span class="menu-title">{{ __('Account Management') }}</span>
    <div class="devider_line"></div>
</li>

<li>
    <a class="menu {{ request()->routeIs('admin.profile.index') ? 'active' : '' }}"
        href="{{ route('admin.profile.index') }}">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/user-circle.svg') }}" alt="icon" loading="lazy" />
            {{ __('Profile') }}
        </span>
    </a>
</li>

<li>
    <a class="menu {{ request()->routeIs('admin.profile.change-password') ? 'active' : '' }}"
        href="{{ route('admin.profile.change-password') }}">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/file-settings.svg') }}" alt="icon"
                loading="lazy" />
            {{ __('Change Password') }}
        </span>
    </a>
</li>

<li>
    <a class="menu logout" href="javascript:void(0)">
        <span>
            <img class="menu-icon" src="{{ asset('assets/icons-admin/log-out.svg') }}" alt="icon" loading="lazy" />
            {{ __('Logout') }}
        </span>
    </a>
</li>