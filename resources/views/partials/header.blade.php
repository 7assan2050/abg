<header class="header">
    <div class="header-top">
        <div class="container">
            <div class="header-top-content">
                <div class="contact-info">
                    <a href="tel:+966509790930"><i class="fas fa-phone"></i> +966 50 979 0930</a>
                    <a href="mailto:info@abaqalmasar.com"><i class="fas fa-envelope"></i> info@abaqalmasar.com</a>
                </div>
                <div class="social-links">
                    <a href="#" target="_blank"><i class="fab fa-linkedin"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-twitter"></i></a>
                    <a href="#" target="_blank"><i class="fab fa-facebook"></i></a>
                </div>
            </div>
        </div>
    </div>
    
    <nav class="main-nav">
        <div class="container">
            <div class="nav-content">
                <a href="{{ route('home') }}" class="logo">
                    <div class="logo-icon">
                        <i class="fas fa-route"></i>
                    </div>
                    <div class="logo-text">
                        <span class="logo-main">عبق المسار</span>
                        <span class="logo-sub">Abaq Almasar</span>
                    </div>
                </a>
                
                <button class="mobile-menu-toggle" id="mobileMenuToggle">
                    <i class="fas fa-bars"></i>
                </button>
                
                <ul class="nav-menu" id="navMenu">
                    <li class="nav-item {{ request()->routeIs('home') ? 'active' : '' }}">
                        <a href="{{ route('home') }}" class="nav-link">الرئيسية</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('products') }}" class="nav-link">
                            المنتجات <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#">نظام إدارة مركز الاتصال</a></li>
                            <li><a href="#">نظام إدارة العلاقات مع العملاء (CRM)</a></li>
                            <li><a href="#">نظام إدارة التذاكر</a></li>
                            <li><a href="#">نظام إدارة الجودة</a></li>
                            <li><a href="#">نظام الاجتماعات</a></li>
                            <li><a href="#">نظام الهاتف الذكي</a></li>
                        </ul>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('solutions') }}" class="nav-link">
                            الحلول <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#">خدمة العملاء</a></li>
                            <li><a href="#">تحصيل الديون</a></li>
                            <li><a href="#">المبيعات والتسويق</a></li>
                        </ul>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="#" class="nav-link">
                            الصناعات <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="#">الخدمات المالية</a></li>
                            <li><a href="#">التأمين</a></li>
                            <li><a href="#">الخدمات اللوجستية</a></li>
                        </ul>
                    </li>
                    <li class="nav-item {{ request()->routeIs('services') ? 'active' : '' }}">
                        <a href="{{ route('services') }}" class="nav-link">الخدمات</a>
                    </li>
                    <li class="nav-item has-dropdown">
                        <a href="{{ route('about') }}" class="nav-link">
                            من نحن <i class="fas fa-chevron-down"></i>
                        </a>
                        <ul class="dropdown-menu">
                            <li><a href="{{ route('about') }}">عن الشركة</a></li>
                            <li><a href="#">الوظائف</a></li>
                            <li><a href="{{ route('contact') }}">اتصل بنا</a></li>
                        </ul>
                    </li>
                </ul>
                
                <a href="{{ route('contact') }}" class="btn btn-primary nav-cta">
                    <i class="fas fa-calendar-check"></i>
                    طلب عرض توضيحي
                </a>
            </div>
        </div>
    </nav>
</header>
