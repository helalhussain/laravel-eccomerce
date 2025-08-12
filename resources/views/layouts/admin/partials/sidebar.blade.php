        <!-- ========== Left Sidebar Start ========== -->
        <div class="vertical-menu">

            <div data-simplebar class="h-100">

                <div class="user-sidebar text-center" style="background-color: #000000;">
                    <div class="dropdown">
                        <div class="user-img">
                            <img src="{{ uploaded_file(auth()->user()->image) }}" alt="{{ auth()->user()->name }}" class="rounded-circle">
                            <span class="avatar-online bg-success"></span>
                        </div>
                        <div class="user-info">
                            <h5 class="mt-3 font-size-16 text-white">{{ auth()->user()->name }}</h5>
                            <span class="font-size-13 text-white-50">{{ auth()->user()->role?->name }}</span>
                        </div>
                    </div>
                </div>
                <!--- Sidemenu -->
                <div id="sidebar-menu">
                    <!-- Left Menu Start -->
                    <ul class="metismenu list-unstyled" id="side-menu">
                        <li class="menu-title">Menu</li>

                        @can('show_dashboard')
                            <x-admin.navlink
                                label="Dashboard"
                                :url="route('admin.dashboard')"
                                icon="dripicons-home"
                            />
                        @endcan

                        <x-admin.navlink
                            label="Roles & Permissions"
                            icon="dripicons-cart"
                            :items="[
                                ['label' => 'Role', 'url' => route('admin.role.index'), 'permission' => 'show_role'],
                                ['label' => 'User', 'url' => route('admin.user.index'), 'permission' => 'show_user'],
                            ]"
                        />

                        @can('show_stock')
                            <x-admin.navlink
                                label="Stock"
                                :url="route('admin.stock.index')"
                                icon="dripicons-cart"
                            />
                        @endcan

                        <x-admin.navlink
                            label="Product"
                            icon="dripicons-cart"
                            :items="[
                                ['label' => 'Category', 'url' => route('admin.category.index'), 'permission' => 'show_category'],
                                ['label' => 'Sub category', 'url' => route('admin.subcategory.index'), 'permission' => 'show_sub_category'],
                                ['label' => 'Size', 'url' => route('admin.size.index'), 'permission' => 'show_size'],
                                ['label' => 'Color', 'url' => route('admin.color.index'), 'permission' => 'show_color'],
                                ['label' => 'Product', 'url' => route('admin.product.index'), 'permission' => 'show_product'],
                                ['label' => 'Fitting', 'url' => route('admin.fitting.index'), 'permission' => 'show_fitting'],
                            ]"
                        />
                        <x-admin.navlink
                            label="Setting"
                            icon="dripicons-gear"
                            :items="[
                                ['label' => 'General setting', 'url' => route('admin.setting.setting'), 'permission' => 'edit_setting'],
                                ['label' => 'Logo icon', 'url' => route('admin.setting.logo.icon'), 'permission' => 'edit_setting'],
                            ]"
                        />

                        <li class="menu-title">Extras</li>


                    </ul>
                </div>
                <!-- Sidebar -->
            </div>
        </div>
        <!-- Left Sidebar End -->
