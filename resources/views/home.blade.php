@extends('layouts.app')

@section('title', 'عبق المسار')
@section('subtitle', 'حلول تقنية مبتكرة لإدارة الأعمال')

@section('content')

<!-- Hero Section -->
<section class="hero">
    <div class="hero-bg">
        <div class="hero-pattern"></div>
    </div>
    <div class="container">
        <div class="hero-content">
            <div class="hero-text">
                <h1 class="hero-title">
                    <span class="highlight">حلول مركز الاتصال</span>
                    المتكاملة
                </h1>
                <p class="hero-description">
                    إدارة رحلة عملائك بكفاءة عالية من خلال منصة متكاملة وموثوقة لمركز الاتصال متعدد القنوات. نحن نقدم حلولاً مبتكرة لتحسين تجربة العملاء وزيادة كفاءة أعمالك.
                </p>
                <div class="hero-buttons">
                    <a href="{{ route('contact') }}" class="btn btn-primary btn-lg">
                        <i class="fas fa-calendar-check"></i>
                        طلب عرض توضيحي
                    </a>
                    <a href="{{ route('products') }}" class="btn btn-outline btn-lg">
                        <i class="fas fa-play-circle"></i>
                        استكشف منتجاتنا
                    </a>
                    <a href="https://wa.me/966509790930" target="_blank" class="btn btn-success btn-lg" style="background-color: #25D366; border-color: #25D366;">
                        <i class="fab fa-whatsapp"></i>
                        تواصل معنا على واتساب
                    </a>
                </div>
                <div class="hero-stats">
                    <div class="stat-item">
                        <span class="stat-number">+500</span>
                        <span class="stat-label">عميل سعيد</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">+10</span>
                        <span class="stat-label">سنوات خبرة</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">24/7</span>
                        <span class="stat-label">دعم فني</span>
                    </div>
                </div>
            </div>
            <div class="hero-image">
                <div class="hero-image-wrapper">
                    <div class="floating-card card-1">
                        <i class="fas fa-headset"></i>
                        <span>دعم متميز</span>
                    </div>
                    <div class="floating-card card-2">
                        <i class="fas fa-chart-line"></i>
                        <span>تحليلات ذكية</span>
                    </div>
                    <div class="floating-card card-3">
                        <i class="fas fa-users"></i>
                        <span>فرق متعاونة</span>
                    </div>
                    <div class="main-illustration">
                        <i class="fas fa-network-wired"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="hero-wave">
        <svg viewBox="0 0 1440 120" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0 120L60 110C120 100 240 80 360 70C480 60 600 60 720 65C840 70 960 80 1080 85C1200 90 1320 90 1380 90L1440 90V120H1380C1320 120 1200 120 1080 120C960 120 840 120 720 120C600 120 480 120 360 120C240 120 120 120 60 120H0Z" fill="white"/>
        </svg>
    </div>
</section>

<!-- Features Section -->
<section class="features section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">لماذا نحن</span>
            <h2 class="section-title">حلول متكاملة لتحسين تجربة العملاء</h2>
            <p class="section-description">
                حلول مركز الاتصال الكاملة مع وظائف شاملة للعمليات الواردة والصادرة، متكاملة بالكامل مع حلول CRM للحفاظ على الرؤية عبر جميع الأعمال.
            </p>
        </div>
        
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-magic"></i>
                </div>
                <h3>حول تجربة عملائك</h3>
                <p>قدم لعملائك دعماً متناسقاً عبر القنوات (الهاتف، الدردشة، البريد، التواصل الاجتماعي) لتقديم تجارب فريدة ومخصصة.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-user-tie"></i>
                </div>
                <h3>تمكين فريقك</h3>
                <p>زود الوكلاء بواجهة موحدة لجميع التفاعلات عبر القنوات المختلفة وساعدهم على التركيز على هدفهم الأول: عملاؤك.</p>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-chart-bar"></i>
                </div>
                <h3>حسّن نتائج أعمالك</h3>
                <p>استفد من أدوات التحليلات والتقارير المدمجة لمساعدة صناع القرار على تحسين العمليات اليومية.</p>
            </div>
        </div>
    </div>
</section>

<!-- Products Section -->
<section class="products section-padding bg-light">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">منتجاتنا</span>
            <h2 class="section-title">حلول متكاملة لإدارة الأعمال</h2>
            <p class="section-description">
                نظام بيئي كامل من الأدوات لإدارة تفاعلات العملاء والاستفسارات والشكاوى
            </p>
        </div>
        
        <div class="products-grid">
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>نظام مركز الاتصال</h3>
                <p>إدارة تفاعلات العملاء عبر الصوت والدردشة والبريد والتواصل الاجتماعي والرسائل والفيديو.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-funnel-dollar"></i>
                </div>
                <h3>نظام إدارة العملاء المحتملين</h3>
                <p>تحكم في عملية المبيعات من اكتساب العميل المحتمل إلى الإغلاق الناجح.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <h3>نظام إدارة العلاقات (CRM)</h3>
                <p>نظام CRM شامل لتنظيم علاقات العملاء وتتبع التفاعلات وزيادة المبيعات.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <h3>نظام إدارة التذاكر</h3>
                <p>تتبع شكاوى واستفسارات العملاء بنظام تذاكر قوي ومرن.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-award"></i>
                </div>
                <h3>نظام إدارة الجودة</h3>
                <p>أدوات لضمان جودة مركز الاتصال والامتثال، التقاط وتقييم التفاعلات.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
            
            <div class="product-card">
                <div class="product-icon">
                    <i class="fas fa-phone-office"></i>
                </div>
                <h3>نظام الهاتف الذكي (IP-PBX)</h3>
                <p>حلول اتصالات تجارية لإدارة المكالمات والواتساب والرسائل النصية.</p>
                <a href="#" class="product-link">
                    اقرأ المزيد <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Solutions Section -->
<section class="solutions section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">الحلول</span>
            <h2 class="section-title">حلول متكاملة لجميع احتياجاتك</h2>
            <p class="section-description">
                حلول متكاملة لخدمة العملاء والمبيعات والتسويق وتحصيل الديون
            </p>
        </div>
        
        <div class="solutions-grid">
            <div class="solution-card">
                <div class="solution-image">
                    <i class="fas fa-user-headset"></i>
                </div>
                <div class="solution-content">
                    <h3>خدمة العملاء</h3>
                    <p>تتبع وراقب طلبات وشكاوى واستفسارات العملاء مع حلول خدمة عملاء متعددة القنوات.</p>
                    <a href="#" class="solution-link">
                        اقرأ المزيد <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
            
            <div class="solution-card">
                <div class="solution-image">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="solution-content">
                    <h3>تحصيل الديون</h3>
                    <p>حلول تحصيل بديهية ومتكاملة لتشغيل قسم التحصيل وزيادة معدلات التحصيل.</p>
                    <a href="#" class="solution-link">
                        اقرأ المزيد <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
            
            <div class="solution-card">
                <div class="solution-image">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="solution-content">
                    <h3>المبيعات والتسويق</h3>
                    <p>استفد من برنامج الاتصال القوي لإدارة الحملات التسويقية وزيادة الإنتاجية.</p>
                    <a href="#" class="solution-link">
                        اقرأ المزيد <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
    <div class="container">
        <div class="cta-content">
            <div class="cta-text">
                <h2>هل أنت مستعد لتحويل تجربة عملائك؟</h2>
                <p>انضم إلى أكثر من 500 عميل يثقون بنا لتحسين أعمالهم</p>
            </div>
            <div class="cta-buttons">
                <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-calendar-check"></i>
                    احجز عرضاً توضيحياً
                </a>
            </div>
        </div>
    </div>
</section>

@endsection
