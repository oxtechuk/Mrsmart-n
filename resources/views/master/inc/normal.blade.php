<div class="sidebar-logo text-center">
    <a href="{{ route('back.dashboard') }}">
        <img src="{{ url('storage/images/2h8Yicon.png') }}" 
             alt="Logo" 
             class="img-fluid">
    </a>
</div>






<ul class="nav">
    <li class="nav-item">
        <a href="{{ route('back.dashboard') }}">
            <i class="fas fa-home"></i>
            <p>{{ __('Dashboard') }}</p>
        </a>
    </li>

    @php
        if (Auth::guard('admin')->user()->role->section != 'null') {
            $section = json_decode(Auth::guard('admin')->user()->role->section, true);
        } else {
            $section = [];
        }
    @endphp

    @if (in_array('Manage Orders', $section) || in_array('Transactions', $section))
        <!-- Sales Section -->
        <li class="nav-section">
            <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
            </span>
            <h4 class="text-section">{{ __('Sales') }}</h4>
        </li>
    @endif

    @if (in_array('Manage Orders', $section) || in_array('View Orders', $section))
        <li class="nav-item {{ request()->is('orders/*') ? 'submenu' : '' }}">
            <a data-toggle="collapse" href="#order">
                <i class="fab fa-first-order"></i>
                <p>{{ __('Orders') }} </p>
                <span class="caret"></span>
            </a>
            <div class="collapse" id="order">
                <ul class="nav nav-collapse">
                    <li class="{{!request()->input('type') && request()->is('admin/orders') ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') }}">
                            <span class="sub-item">{{ __('All Orders') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->input('type') == 'Pending' ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') . '?type=' . 'Pending' }}">
                            <span class="sub-item">{{ __('Pending') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->input('type') == 'In Progress' ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') . '?type=' . 'In Progress' }}">
                            <span class="sub-item">{{ __('Processing') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->input('type') == 'Delivered' ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') . '?type=' . 'Delivered' }}">
                            <span class="sub-item">{{ __('Completed') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->input('type') == 'Canceled' ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') . '?type=' . 'Canceled' }}">
                            <span class="sub-item">{{ __('Canceled') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->input('type') == 'Returned' ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.order.index') . '?type=' . 'Returned' }}">
                            <span class="sub-item">{{ __('Returned') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->is('admin/part-requests') ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.part_request.index') }}">
                            <span class="sub-item">{{ __('Part Requests') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->is('admin/contact-messages') ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.contact_message.index') }}">
                            <span class="sub-item">{{ __('Contact Messages') }}</span>
                        </a>
                    </li>
                    <li class="{{request()->is('admin/return-requests') ? 'active' : ''}}">
                        <a class="sub-link" href="{{ route('back.return_request.index') }}">
                            <span class="sub-item">{{ __('Return Requests') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    @endif

    @if (in_array('Transactions', $section))
        <li class="nav-item">
            <a href="{{ route('back.transaction.index') }}">
                <i class="fas fa-random"></i>
                <p>{{ __('Transactions') }}</p>
            </a>
        </li>
    @endif

    @if (in_array('Manage Products', $section) || in_array('Manage Categories', $section))
        <!-- Products Section -->
        <li class="nav-section">
            <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
            </span>
            <h4 class="text-section">{{ __('Catalog') }}</h4>
        </li>
    @endif

    @if (in_array('Manage Products', $section) || in_array('View Products', $section))
        <li class="nav-item">
            <a data-toggle="collapse" href="#items">
                <i class="fab fa-product-hunt"></i>
                <p>{{ __('Products') }}</p>
                <span class="caret"></span>
            </a>
            <div class="collapse" id="items">
                <ul class="nav nav-collapse">
                    <li>
                        <a class="sub-link" href="{{ route('back.item.index') }}">
                            <span class="sub-item">{{ __('All Products') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.item.create.simple') }}">
                            <span class="sub-item">{{ __('Add Simple Product') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.item.create.variation') }}">
                            <span class="sub-item">{{ __('Add Variation Product') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.item.stock.out') }}">
                            <span class="sub-item">{{ __('Out of Stock') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.bulk.product.index') }}">
                            <span class="sub-item">{{ __('Import/ Export') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.shipping_property.index') }}">
                            <span class="sub-item">{{ __('Shipping & Delivery Info') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.review.index') }}">
                            <span class="sub-item">{{ __('Reviews') }}</span></a>
                    </li>

                </ul>
            </div>
        </li>
    @endif

    @if (in_array('Manage Categories', $section))
        <li class="nav-item">
            <a data-toggle="collapse" href="#category">
                <i class="fas fa-list-alt"></i>
                <p>{{ __('Categories') }}</p>
                <span class="caret"></span>
            </a>
            <div class="collapse" id="category">
                <ul class="nav nav-collapse">
                    <li>
                        <a class="sub-link" href="{{ route('back.category.index') }}">
                            <span class="sub-item">{{ __('Main Categories') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.subcategory.index') }}">
                            <span class="sub-item">{{ __('Subcategories') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.childcategory.index') }}">
                            <span class="sub-item">{{ __('Child Categories') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.subchildcategory.index') }}">
                            <span class="sub-item">{{ __('Sub-Child Categories') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.grandchildcategory.index') }}">
                            <span class="sub-item">{{ __('Grand-Child Categories') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.brand.index') }}">
                            <span class="sub-item">{{ __('Brands') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    @endif

    @if (in_array('Customer List', $section) || in_array('Manages Tickets', $section) || in_array('Subscribers List', $section))
        <!-- People Section -->
        <li class="nav-section">
            <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
            </span>
            <h4 class="text-section">{{ __('People') }}</h4>
        </li>
    @endif

    @if (in_array('Customer List', $section))
        <li class="nav-item">
            <a href="{{ route('back.user.index') }}">
                <i class="fas fa-users"></i>
                <p>{{ __('Customers') }}</p>
            </a>
        </li>
    @endif


    @if (in_array('Subscribers List',$section))
    <li class="nav-item">
        <a href="{{ route('back.subscribers.index') }}">
            <i class="fab fa-telegram-plane"></i>
            <p>{{ __('Subscribers') }}</p>
        </a>
    </li>
    @endif


    @if (in_array('Ecommerce',$section))
    <!-- Marketing & Content -->
    <li class="nav-section">
        <span class="sidebar-mini-icon">
            <i class="fa fa-ellipsis-h"></i>
        </span>
    </li>

    <li class="nav-item">
        <a data-toggle="collapse" href="#ecommerce">
            <i class="fas fa-percent"></i>
            <p>{{ __('Marketing') }}</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="ecommerce">
            <ul class="nav nav-collapse">
                <li>
                    <a class="sub-link" href="{{ route('back.code.index') }}">
                        <span class="sub-item">{{ __('Coupons') }}</span></a>
                </li>
                <li>
                    <a class="sub-link" href="{{ route('back.campaign.index') }}">
                        <span class="sub-item">{{ __('Campaigns') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    @endif


    @if (in_array('Manage Site',$section) || in_array('Manage Faqs Contents',$section) || in_array('Manage Blogs',$section) || in_array('Manages Pages',$section))
    <li class="nav-item">
        <a data-toggle="collapse" href="#content">
            <i class="fas fa-layer-group"></i>
            <p>{{ __('Website Content') }}</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="content">
            <ul class="nav nav-collapse">
                @if (in_array('Manage Site',$section))
                
                <li>
                    <a class="sub-link" href="{{ route('back.homePage') }}">
                        <span class="sub-item">{{ __('Home Page') }}</span>
                    </a>
                </li>


                 <li class="sub-link ">
                                <a href="{{ route('back.language.index') }}">
                                <span class="sub-item"> {{ __('Languages') }} </span>
                            </a>
                        </li>   
              <!--  <li>
                   <a  class="sub-link" href="{{ route('back.slider.index') }}">
                       <span class="sub-item">{{ __('Sliders') }}</span>
                   </a>
               </li>
               <li>
                   <a class="sub-link" href="{{ route('back.service.index') }}">
                       <span class="sub-item">{{ __('Services') }}</span>
                   </a>
               </li>
                @endif
                
                @if (in_array('Manages Pages',$section))
                <li>
                    <a class="sub-link" href="{{ route('back.page.index') }}">
                        <span class="sub-item">{{ __('Pages') }}</span>
                    </a>
                </li>
                @endif

                @if (in_array('Manage Blogs',$section))
                <li>
                    <a class="sub-link" href="{{ route('back.post.index') }}">
                         <span class="sub-item">{{ __('Blog') }}</span>
                    </a>
                </li>
                @endif

                @if (in_array('Manage Faqs Contents',$section))
                 <li>
                    <a class="sub-link" href="{{ route('back.faq.index') }}">
                         <span class="sub-item">{{ __('FAQs') }}</span>
                    </a>
                </li>
                @endif -->
            </ul>
        </div>
    </li>
    @endif

    
    @if (in_array('Manage Site',$section) || in_array('Manage System User',$section) || in_array('System Backup',$section))
        <!-- System -->
        <li class="nav-section">
            <span class="sidebar-mini-icon">
                <i class="fa fa-ellipsis-h"></i>
            </span>
            <h4 class="text-section">{{ __('System') }}</h4>
        </li>
    @endif

    @if (in_array('Manage Site',$section))
        <li class="nav-item">
            <a data-toggle="collapse" href="#settings">
                <i class="fas fa-cog"></i>
                <p>{{ __('Settings') }}</p>
                <span class="caret"></span>
            </a>
            <div class="collapse" id="settings">
                <ul class="nav nav-collapse">
                    <li>
                        <a class="sub-link" href="{{ route('back.setting.system') }}">
                            <span class="sub-item">{{ __('General') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.setting.payment') }}">
                            <span class="sub-item">{{ __('Payments') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.shipping.index') }}">
                            <span class="sub-item">{{ __('Shipping') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.state.index') }}">
                            <span class="sub-item">{{ __('Charges') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.tax.index') }}">
                            <span class="sub-item">{{ __('Tax') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.currency.index') }}">
                            <span class="sub-item">{{ __('Currency') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.setting.email') }}">
                            <span class="sub-item">{{ __('Email') }}</span>
                        </a>
                    </li>
                    <li>
                        <a class="sub-link" href="{{ route('back.setting.sms') }}">
                            <span class="sub-item">{{ __('SMS') }}</span>
                        </a>
                    </li>
                </ul>
            </div>
        </li>
    @endif

    @if (in_array('Manage System User',$section))
    <li class="nav-item">
        <a data-toggle="collapse" href="#staff">
            <i class="fas fa-user-shield"></i>
            <p>{{ __('Staff') }}</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="staff">
            <ul class="nav nav-collapse">
                <li>
                    <a class="sub-link" href="{{ route('back.staff.index') }}">
                        <span class="sub-item">{{ __('All Staff') }}</span>
                    </a>
                </li>
                <li>
                    <a class="sub-link" href="{{ route('back.role.index') }}">
                        <span class="sub-item">{{ __('Permissions') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    @endif

    @if (in_array('System Backup',$section))
    <li class="nav-item">
        <a data-toggle="collapse" href="#backup">
            <i class="fas fa-database"></i>
            <p>{{ __('Backup') }}</p>
            <span class="caret"></span>
        </a>
        <div class="collapse" id="backup">
            <ul class="nav nav-collapse">
                <li>
                    <a class="sub-link" href="{{ route('back.system.backup') }}">
                        <span class="sub-item">{{ __('System') }}</span>
                    </a>
                </li>
                <li>
                    <a class="sub-link" href="{{ route('back.database.backup') }}">
                        <span class="sub-item">{{ __('Database') }}</span>
                    </a>
                </li>
            </ul>
        </div>
    </li>
    @endif

    <li class="nav-item">
        <a href="{{ route('front.cache.clear') }}">
            <i class="fas fa-bolt"></i>
            <p>{{ __('Clear Cache') }}</p>
        </a>
    </li>
    <li class="nav-item">
        <a href="{{ route('back.setting.maintainance') }}">
            <i class="fas fa-power-off"></i>
            <p>{{ __('Maintenance') }}</p>
        </a>
    </li>



 </ul>



 <style>
    .sidebar,
    .sidebar * {
        box-sizing: border-box !important;
    }

    /* ===============================
   LOGO
==
/* ===============================
   SIDEBAR RESET & FIX
================================= */
.sidebar,
.sidebar * {
    box-sizing: border-box !important;
}

/* ===============================
   LOGO
================================= */
.sidebar-logo {
    margin-bottom: 20px !important;
    text-align: center !important;
    border-bottom: 1px solid rgba(255,255,255,0.08) !important;
}

.sidebar-logo img {
    max-width: 100px !important;
    height: auto !important;
    display: inline-block !important;
}

/* ===============================
   MAIN NAV
================================= */
.sidebar .nav {
    margin: 0 !important;
    padding: 0 10px !important;
    list-style: none !important;
}

/* ===============================
   NAV ITEM
================================= */
.sidebar .nav-item {
    margin-bottom: 6px !important;
}

.sidebar .nav-item > a {
    display: flex !important;
    align-items: center !important;
  
   
    border-radius: 8px !important;
    color: #ffffff !important;
    font-size: 14px !important;
    font-weight: 500 !important;
    transition: all 0.25s ease !important;
}

/* Hover */
.sidebar .nav-item > a:hover {
    background: rgba(255,255,255,0.08) !important;
    text-decoration: none !important;
}

/* Active */
.sidebar .nav-item.active > a,
.sidebar .nav-item.submenu > a {
    background: rgba(255,255,255,0.12) !important;
}

/* ===============================
   ICONS
================================= */
.sidebar .nav-item i {
    font-size: 18px !important;
    min-width: 22px !important;
    text-align: center !important;
    color: #ffffff !important;
}

/* ===============================
   TEXT
================================= */
.sidebar .nav-item p {
    margin: 0 !important;
    line-height: 1 !important;
    white-space: nowrap !important;
}

/* ===============================
   SECTION TITLES
================================= */
.sidebar .nav-section {
    margin: 20px 0 10px !important;
    padding: 0 15px !important;
}

.sidebar .nav-section h4 {
      text-align: right;
    font-size: 15px !important;
    font-weight: 700 !important;
    text-transform: uppercase !important;
    letter-spacing: 1px !important;
    color: rgb(228 78 27) !important;
    margin: 0 !important;
}

/* ===============================
   SUB MENU
================================= */
.sidebar .nav-collapse {
    margin-top: 8px !important;
}

.sidebar .nav-collapse li {
    margin-bottom: 6px !important;
}

.sidebar .nav-collapse a {
    padding: 8px 10px !important;
    font-size: 13px !important;
    color: rgba(255,255,255,0.85) !important;
    border-radius: 6px !important;
}

.sidebar .nav-collapse a:hover {
    background: rgba(255,255,255,0.08) !important;
}

/* Active sub item */
.sidebar .nav-collapse li.active > a {
    background: rgba(255,255,255,0.15) !important;
}

/* ===============================
   CARET ICON
================================= */
.sidebar .caret {
    margin-left: auto !important;
    font-size: 12px !important;
    opacity: 0.7 !important;
}
    </style>
