@extends('layouts.app')

@section('title', 'من نحن')
@section('subtitle', 'تعرف على شركة عبق المسار')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>من نحن</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">من نحن</li>
            </ol>
        </nav>
    </div>
</section>

<section class="about-content section-padding">
    <div class="container">
        <div class="about-grid">
            <div class="about-text">
                <span class="section-badge">عن الشركة</span>
                <h2>نحن نبني مستقبل الأعمال التقنية</h2>
                <p>شركة عبق المسار هي شركة سعودية رائدة في مجال الحلول التقنية المبتكرة. نحن متخصصون في تقديم حلول متكاملة لإدارة مراكز الاتصال وإدارة علاقات العملاء (CRM) والاتصالات الذكية.</p>
                <p>منذ تأسيسنا، عملنا مع أكثر من 500 عميل في مختلف القطاعات بما في ذلك الخدمات المالية والتأمين والخدمات اللوجستية والتجزئة.</p>
                
                <div class="about-values">
                    <div class="value-item">
                        <i class="fas fa-lightbulb"></i>
                        <div>
                            <h4>الابتكار</h4>
                            <p>نحن نسعى دائماً لتقديم حلول مبتكرة تتجاوز توقعات عملائنا</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-handshake"></i>
                        <div>
                            <h4>الشراكة</h4>
                            <p>نؤمن ببناء علاقات طويلة الأمد مع عملائنا كشركاء حقيقيين</p>
                        </div>
                    </div>
                    <div class="value-item">
                        <i class="fas fa-shield-alt"></i>
                        <div>
                            <h4>الموثوقية</h4>
                            <p>نضمن أعلى معايير الجودة والأمان في جميع حلولنا</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="about-image">
                <div class="about-image-wrapper">
                    <i class="fas fa-building"></i>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="stats-section section-padding bg-primary">
    <div class="container">
        <div class="stats-grid">
            <div class="stat-box">
                <span class="stat-number">+500</span>
                <span class="stat-text">عميل سعيد</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">+10</span>
                <span class="stat-text">سنوات خبرة</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">+50</span>
                <span class="stat-text">موظف متخصص</span>
            </div>
            <div class="stat-box">
                <span class="stat-number">24/7</span>
                <span class="stat-text">دعم فني</span>
            </div>
        </div>
    </div>
</section>

@endsection
