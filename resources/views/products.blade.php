@extends('layouts.app')

@section('title', 'منتجاتنا')
@section('subtitle', 'اكتشف حلولنا المتكاملة')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>منتجاتنا</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">المنتجات</li>
            </ol>
        </nav>
    </div>
</section>

<section class="products-page section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">منتجاتنا</span>
            <h2 class="section-title">نظام بيئي متكامل من الأدوات</h2>
            <p class="section-description">
                مجموعة شاملة من المنتجات لإدارة تفاعلات العملاء وتحسين أداء أعمالك
            </p>
        </div>
        
        <div class="products-list">
            <div class="product-detail-card">
                <div class="product-detail-icon">
                    <i class="fas fa-headset"></i>
                </div>
                <div class="product-detail-content">
                    <h3>نظام مركز الاتصال</h3>
                    <p>نظام مركز الاتصال الشامل يساعدك على إدارة تفاعلات العملاء بما في ذلك الصوت والدردشة والبريد الإلكتروني والتواصل الاجتماعي والرسائل القصيرة والفيديو. عزز إنتاجية الوكلاء مع حلول مركز اتصال متكاملة.</p>
                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> دعم متعدد القنوات</li>
                        <li><i class="fas fa-check"></i> توجيه ذكي للمكالمات</li>
                        <li><i class="fas fa-check"></i> تسجيل المكالمات</li>
                        <li><i class="fas fa-check"></i> تقارير وتحليلات</li>
                    </ul>
                    <a href="#" class="btn btn-primary">اعرف المزيد</a>
                </div>
            </div>
            
            <div class="product-detail-card">
                <div class="product-detail-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="product-detail-content">
                    <h3>نظام إدارة العلاقات (CRM)</h3>
                    <p>بناء تجارب عملاء حديثة على منصة CRM واحدة. نظم ونمِّ علاقات العملاء، و streamline العمليات، وزد المبيعات، وحسن خدمة العملاء.</p>
                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> تتبع العملاء</li>
                        <li><i class="fas fa-check"></i> إدارة المبيعات</li>
                        <li><i class="fas fa-check"></i> أتمتة التسويق</li>
                        <li><i class="fas fa-check"></i> تقارير متقدمة</li>
                    </ul>
                    <a href="#" class="btn btn-primary">اعرف المزيد</a>
                </div>
            </div>
            
            <div class="product-detail-card">
                <div class="product-detail-icon">
                    <i class="fas fa-ticket-alt"></i>
                </div>
                <div class="product-detail-content">
                    <h3>نظام إدارة التذاكر</h3>
                    <p>حسّن معدل رضا العملاء مع نظام تذاكر قوي ومرن. تابع شكاوى واستفسارات العملاء وضمان الامتثال للمعايير.</p>
                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> إدارة التذاكر</li>
                        <li><i class="fas fa-check"></i> SLA Monitoring</li>
                        <li><i class="fas fa-check"></i> Knowledge Base</li>
                        <li><i class="fas fa-check"></i> Workflow Automation</li>
                    </ul>
                    <a href="#" class="btn btn-primary">اعرف المزيد</a>
                </div>
            </div>
            
            <div class="product-detail-card">
                <div class="product-detail-icon">
                    <i class="fas fa-award"></i>
                </div>
                <div class="product-detail-content">
                    <h3>نظام إدارة الجودة</h3>
                    <p>يوفر نظام إدارة الجودة مجموعة من الأدوات لمساعدتك على ضمان جودة مركز الاتصال والامتثال. التقاط وتقييم التفاعلات عبر قنوات الصوت والرقمية.</p>
                    <ul class="product-features">
                        <li><i class="fas fa-check"></i> تقييم التفاعلات</li>
                        <li><i class="fas fa-check"></i> تسجيل الشاشة</li>
                        <li><i class="fas fa-check"></i> تقارير الجودة</li>
                        <li><i class="fas fa-check"></i> Training Tools</li>
                    </ul>
                    <a href="#" class="btn btn-primary">اعرف المزيد</a>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
