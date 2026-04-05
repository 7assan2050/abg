@extends('layouts.app')

@section('title', 'خدماتنا')
@section('subtitle', 'خدمات احترافية لنجاحك')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>خدماتنا</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">الخدمات</li>
            </ol>
        </nav>
    </div>
</section>

<section class="services-page section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">خدماتنا</span>
            <h2 class="section-title">خدمات احترافية لضمان نجاحك</h2>
            <p class="section-description">
                نقدم مجموعة شاملة من الخدمات لدعمك في كل خطوة
            </p>
        </div>
        
        <div class="services-grid">
            <div class="service-card-large">
                <div class="service-icon-large">
                    <i class="fas fa-tools"></i>
                </div>
                <h3>خدمات استشارية</h3>
                <p>فريقنا من الخبراء جاهز لمساعدتك في تحليل احتياجات عملك وتصميم الحلول المثلى. نقدم استشارات شاملة في مجالات:</p>
                <ul>
                    <li>تقييم احتياجات مركز الاتصال</li>
                    <li>تصميم سير العمل</li>
                    <li>التخطيط الاستراتيجي</li>
                    <li>تحسين الأداء</li>
                </ul>
            </div>
            
            <div class="service-card-large">
                <div class="service-icon-large">
                    <i class="fas fa-cogs"></i>
                </div>
                <h3>التنفيذ والتخصيص</h3>
                <p>نقدم خدمات تنفيذ شاملة لضمان انتقال سلس إلى حلولنا. يشمل ذلك:</p>
                <ul>
                    <li>الإعداد والتكوين</li>
                    <li>التخصيص حسب احتياجاتك</li>
                    <li>التكامل مع الأنظمة الحالية</li>
                    <li>اختبار الجودة</li>
                </ul>
            </div>
            
            <div class="service-card-large">
                <div class="service-icon-large">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <h3>التدريب والتطوير</h3>
                <p>برامج تدريب شاملة لضمان استفادة قصوى من حلولنا:</p>
                <ul>
                    <li>تدريب المستخدمين</li>
                    <li>تدريب المشرفين</li>
                    <li>تدريب المديرين</li>
                    <li>المواد التعليمية الإلكترونية</li>
                </ul>
            </div>
            
            <div class="service-card-large">
                <div class="service-icon-large">
                    <i class="fas fa-headset"></i>
                </div>
                <h3>الدعم الفني</h3>
                <p>دعم فني على مدار الساعة طوال أيام الأسبوع لضمان استمرارية أعمالك:</p>
                <ul>
                    <li>دعم 24/7</li>
                    <li>فريق دعم محلي</li>
                    <li>استجابة سريعة</li>
                    <li>صيانة وتحديثات</li>
                </ul>
            </div>
        </div>
    </div>
</section>

@endsection
