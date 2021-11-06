<aside class="sidebar bg-light shadow-sm">
    <div class="scrollbar-inner">
        <div class="user">
            <div class="user__info" data-toggle="dropdown">
                <img class="user__img" src="/images/demo/profile-pics/8.jpg" alt="">
                <div>
                    <div class="user__name">{{Auth::user()->name}}</div>
                    <div class="user__email">{{Auth::user()->email}}</div>
                </div>
            </div>
        </div>

        <ul class="navigation">
            @can('view-dashboard')
                <li class="navigation__active"><a href="/"><i class="zmdi zmdi-home"></i> Dashboard</a></li>
            @endcan
            @can('view-orders')
                <li><a href="{{route('web::orders.index')}}"><i class="zmdi zmdi-book"></i> Orders</a></li>
            @endcan
            <li class="navigation__sub navigation__sub--toggled">
                <a href=""><i class="zmdi zmdi-view-list"></i> Reports</a>
                <ul>
                    @can('view-order-item-report')
                        <li><a href="{{route('web::order-items.sales-report')}}"><i class="zmdi zmdi-trending-up"></i>
                                Order Items Report</a></li>
                    @endcan
                    @can('view-store-sale-report')
                        <li><a href="{{route('web::store.sales')}}"><i class="zmdi zmdi-trending-up"></i> Store Sale
                                Report</a></li>
                    @endcan
                </ul>
            </li>
            <li class="navigation__sub navigation__sub--toggled">
                <a href=""><i class="zmdi zmdi-store-24"></i> Products</a>
                <ul>
                    @can('view-product')
                        <li><a href="{{route('web::products.index')}}"><i class="zmdi zmdi-store-24 mr-2"></i>All
                                Products</a></li>
                    @endcan
                    @can('view-product-group')
                        <li><a href="{{route('web::product-groups.index')}}"><i class="zmdi zmdi-tag-more mr-2"></i>Groups</a>
                        </li>
                    @endcan
                </ul>
            </li>
            {{-- @can('view-offer')
                    <li><a href="{{route('web::offers.index')}}"><i class="zmdi zmdi-card-giftcard"></i>Offers</a></li>
            @endcan --}}
            @can('view-customer')
                <li><a href="{{route('web::customers.index')}}"><i class="zmdi zmdi-accounts"></i> Customers</a></li>
            @endcan
            @can('view-product-tag')
            <li><a href="{{route('web::tags.index')}}"><i class="zmdi zmdi-tag-more mr-2"></i>Tags</a></li>
            @endcan

            @can('view-store')
                <li class="navigation__sub navigation__sub--toggled">
                    <a href=""><i class="zmdi zmdi-store"></i> Stores</a>
                    <ul>
                        <li><a href="{{route('web::stores.index')}}">All Stores</a></li>
                        @can('view-pos-users')
                            <li><a href="{{route('web::pos-users.index')}}">POS Users</a></li>
                        @endcan
                        <li><a href="{{route('web::vpa.stores.index')}}">Virtual Accounts</a></li>
                        <li>
                            <a href="{{route('web::attribute-groups.index')}}">Attributes</a>
                        </li>
                    </ul>
                </li>
            @endcan

            @can('view-rule')
                <li class="navigation__sub navigation__sub--toggled">
                    <a href=""><i class="zmdi zmdi-local-offer"></i> Rule Engine</a>
                    <ul>
                        <li><a href="{{route('web::rules.index')}}">All Rules</a></li>
                        @can('view-coupon')
                            <li><a href="{{route('web::coupons.index')}}">Coupons</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan

            @can('view-agent')
                <li><a href="{{route('web::agents.index')}}"><i class="zmdi zmdi-store-24"></i> Agents</a></li>
            @endcan

            <li class="navigation__sub navigation__sub--toggled">
                <a href=""><i class="zmdi zmdi-cast"></i> Support & Feedbacks</a>
                <ul>
                    @can('view-feedback')
                        <li><a href="{{route('web::feedback.index')}}"><i class="zmdi zmdi-apps"></i> Feedback</a></li>
                    @endcan
                    @can('view-support')
                        <li><a href="{{route('web::ticket.index')}}"><i class="zmdi zmdi-ticket-star"></i> Support
                                Tickets</a></li>
                    @endcan
                </ul>
            </li>

            @can('view-user')
                <li class="navigation__sub navigation__sub--toggled">
                    <a href=""><i class="zmdi zmdi-developer-board"></i> Permissions</a>
                    <ul>
                        @can('view-role')
                            <li><a href="{{route('web::roles.index')}}">Roles</a></li>
                        @endcan
                        @can('view-user')
                            <li><a href="{{route('web::users.index')}}">Users</a></li>
                        @endcan
                    </ul>
                </li>
            @endcan


            @can('view-app-notifications')
                <li><a href="{{route('web::app-notifications.index')}}"><i class="zmdi zmdi-book"></i>App Notifications</a>
                </li>
            @endcan

            <li class="navigation__sub navigation__sub--toggled">
                <a href=""><i class="zmdi zmdi-settings"></i> Settings</a>
                <ul>
                    @can('view-consumer-app-components')
                        <li><a href="{{route('web::app-components.index')}}">Consumer App</a></li>
                    @endcan
                    @can('view-importer')
                        <li><a href="{{route('web::importers.index')}}">Importer Actions</a></li>
                    @endcan
                    @can('view-chain')
                        <li><a href="{{route('web::chains.index')}}">Chain Profile</a></li>
                    @endcan
                </ul>
            </li>

            <li><a href="{{route('web::info-tab-pos.index')}}"><i class="zmdi zmdi-info"></i> POS Info</a></li>
        </ul>
    </div>
</aside>
