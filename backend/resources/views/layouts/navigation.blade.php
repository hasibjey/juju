<nav class="px-2 py-3">
    <ul class="navigation">
        <li class="zb-nav-item">
            <a href="{{ route('dashboard') }}"
                class="zb-nav-link {{ Route::current()->getName() == 'dashboard' ? 'active' : '' }}">
                <span><i class="fas fa-tachometer-alt"></i></span>
                <span>Dashboard</span>
            </a>
        </li>

        @php
            $settings = Route::is('permission.*', 'role.*', 'admins.*', 'shipping.cost.*', 'coupon.*'); 
            $inventorys = Route::is('navigation.*', 'category.*', 'brand.*', 'color.*', 'size.*', 'product.*');   
        @endphp

        <!-- Inventory navigation -->
        <li class="zb-nav-item">
            <a href="javascript:void(0)"
                class="zb-nav-link {{ $inventorys ? 'active' : '' }}">
                <span><i class="fas fa-warehouse"></i></span>
                <span class="pointer-events-none">Inventory managment</span>
                <i class="fas fa-angle-left {{ $inventorys ? '-rotate-90' : 'rotate-0' }}"></i>
            </a>
            <ul
                class="zb-sub-nav-group {{ $inventorys ? 'sub-active' : '' }}">
                <!-- Product link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('product.index') }}"
                        class="zb-sub-nav-link {{ Route::is('product.*') ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Products</span>
                    </a>
                </li>
                <!-- Category link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('category.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'category.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Categories</span>
                    </a>
                </li>
                <!-- Brand link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('brand.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'brand.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Brands</span>
                    </a>
                </li>
                <!-- Navigation link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('navigation.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'navigation.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Navegations</span>
                    </a>
                </li>
                <!-- Color link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('color.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'color.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Colors</span>
                    </a>
                </li>
                <!-- Size link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('size.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'size.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Sizes</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Order link -->
        <li class="zb-nav-item">
            <a href="javascript:void(0)"
                class="zb-nav-link {{ Route::is('order.*') ? 'active' : '' }}">
                <span><i class="fas fa-truck-moving"></i></span>
                <span class="pointer-events-none">Order managment</span>
                <i class="fas fa-angle-left {{ Route::is('order.*') ? '-rotate-90' : 'rotate-0' }}"></i>
            </a>
            <ul
                class="zb-sub-nav-group {{ Route::is('order.*') ? 'sub-active' : '' }}">
                <li class="zb-sub-nav-item">
                    <a href="{{ route('order.pending') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'order.pending' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Pending</span>
                    </a>
                </li>
                <li class="zb-sub-nav-item">
                    <a href="{{ route('order.processing') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'order.processing' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Processing</span>
                    </a>
                </li>
                <li class="zb-sub-nav-item">
                    <a href="{{ route('order.ondelivery') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'order.ondelivery' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>onDelivery</span>
                    </a>
                </li>
                <li class="zb-sub-nav-item">
                    <a href="{{ route('order.success') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'order.success' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Complete</span>
                    </a>
                </li>
                <li class="zb-sub-nav-item">
                    <a href="{{ route('order.cancle') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'order.cancle' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Cancle</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Contact link -->
        <li class="zb-nav-item">
            <a href="javascript:void(0)"
                class="zb-nav-link {{ Route::is('customer.*') ? 'active' : '' }}">
                <span><i class="fas fa-users"></i></span>
                <span class="pointer-events-none">Contact Managment</span>
                <i class="fas fa-angle-left {{ Route::is('customer.*') ? '-rotate-90' : 'rotate-0' }}"></i>
            </a>
            <ul
                class="zb-sub-nav-group {{ Route::is('customer.*') ? 'sub-active' : '' }}">
                <li class="zb-sub-nav-item">
                    <a href="{{ route('customer.index') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'customer.index' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Customer</span>
                    </a>
                </li>
            </ul>
        </li>

        <!-- Social media navigation -->
        <li class="zb-nav-item">
            <a href="{{ route('social.index') }}"
                class="zb-nav-link {{ Route::current()->getName() == 'social.index' ? 'active' : '' }}">
                <span><i class="fab fa-medapps"></i></span>
                <span>Social widgets</span>
            </a>
        </li>
       
        <!-- Setting navigation -->
        <li class="zb-nav-item">
            <a href="javascript:void(0)"
                class="zb-nav-link {{ $settings ? 'active' : '' }}">
                <span><i class="fas fa-cogs"></i></span>
                <span class="pointer-events-none">Setting</span>
                <i class="fas fa-angle-left {{ $settings ? '-rotate-90' : 'rotate-0' }}"></i>
            </a>
            <ul
                class="zb-sub-nav-group py-0.5 flex-col gap-0.5 transition-300 {{ $settings ? 'sub-active' : '' }}">
                <!-- Admin link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('admins.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'admins.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Admins</span>
                    </a>
                </li>
                <!-- Shipping cost link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('shipping.cost.index') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'shipping.cost.index' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Shipping cost</span>
                    </a>
                </li>
                <!-- Coupon link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('coupon.index') }}"
                        class="zb-sub-nav-link {{ Route::is('coupon.*') ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Coupon</span>
                    </a>
                </li>
                <!-- Permission link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('permission.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'permission.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Permission</span>
                    </a>
                </li>
                <!-- Role link -->
                <li class="zb-sub-nav-item">
                    <a href="{{ route('role.create') }}"
                        class="zb-sub-nav-link {{ Route::current()->getName() == 'role.create' ? 'active' : '' }}">
                        <span class="zb-circle"></span>
                        <span>Role</span>
                    </a>
                </li>
            </ul>
        </li>
    </ul>
</nav>
