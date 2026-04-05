@extends('layouts.app')

@section('title', 'الحلول')
@section('subtitle', 'حلول مصممة خصيصاً لصناعتك')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>حلولنا</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">الحلول</li>
            </ol>
        </nav>
    </div>
</section>

<section class="solutions-page section-padding">
    <div class="container">
        <div class="section-header">
            <span class="section-badge">حلول متخصصة</span>
            <h2 class="section-title">حلول متكاملة لجميع القطاعات</h2>
            <p class="section-description">
                نقدم حلولاً مخصصة تلبي احتياجات مختلف الصناعات
            </p>
        </div>
        
        <div class="solutions-list">
            <div class="solution-detail-card">
                <div class="solution-detail-image">
                    <i class="fas fa-user-headset"></i>
                </div>
                <div class="solution-detail-content">
                    <h3>خدمة العملاء</h3>
                    <p>حلول متعددة القنوات وبديهية لإدارة طلبات وشكاوى واستفسارات العملاء. ضمّن الامتثال للمعايير من خلال تنفيذ سير العمل الصحيحة.</p>
                    <div class="solution-benefits">
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>تتبع متعدد القنوات</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>إدارة SLA</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>تقارير الأداء</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="solution-detail-card">
                <div class="solution-detail-image">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <div class="solution-detail-content">
                    <h3>تحصيل الديون</h3>
                    <p>حلول تحصيل بديهية ومتكاملة لتشغيل قسم التحصيل وزيادة معدلات التحصيل. استفد من برامج الاتصال القوية لزيادة الإنتاجية.</p>
                    <div class="solution-benefits">
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>إدارة الحسابات</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>تخطيط الاتصال</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>تتبع المدفوعات</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="solution-detail-card">
                <div class="solution-detail-image">
                    <i class="fas fa-bullhorn"></i>
                </div>
                <div class="solution-detail-content">
                    <h3>المبيعات والتسويق</h3>
                    <p>استفد من برنامج الاتصال القوي لإدارة الحملات التسويقية، وتعظيم معدل الاتصال وإنتاجية الوكيل. تحكم في عملية المبيعات من الاكتساب إلى الإغلاق.</p>
                    <div class="solution-benefits">
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>إدارة الحملات</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>تتبع العملاء المحتملين</span>
                        </div>
                        <div class="benefit">
                            <i class="fas fa-check-circle"></i>
                            <span>الأتمتة الذكية</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
