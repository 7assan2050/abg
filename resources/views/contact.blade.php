@extends('layouts.app')

@section('title', 'تواصل معنا')
@section('subtitle', 'نحن هنا لمساعدتك')

@section('content')

<section class="page-header">
    <div class="container">
        <h1>تواصل معنا</h1>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">الرئيسية</a></li>
                <li class="breadcrumb-item active">اتصل بنا</li>
            </ol>
        </nav>
    </div>
</section>

<section class="contact-section section-padding">
    <div class="container">
        <div class="contact-grid">
            <div class="contact-info-wrapper">
                <span class="section-badge">معلومات التواصل</span>
                <h2>نحن هنا لمساعدتك</h2>
                <p>فريقنا جاهز للإجابة على جميع استفساراتك ومساعدتك في اختيار الحلول المناسبة لأعمالك.</p>
                
                <div class="contact-info-cards">
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <div class="info-content">
                            <h4>العنوان</h4>
                            <p>الرياض، المملكة العربية السعودية</p>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <div class="info-content">
                            <h4>الهاتف</h4>
                            <a href="tel:+966500000000">+966 50 000 0000</a>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-content">
                            <h4>البريد الإلكتروني</h4>
                            <a href="mailto:info@abaqalmasar.com">info@abaqalmasar.com</a>
                        </div>
                    </div>
                    
                    <div class="info-card">
                        <div class="info-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <div class="info-content">
                            <h4>ساعات العمل</h4>
                            <p>الأحد - الخميس: 9:00 ص - 6:00 م</p>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="contact-form-wrapper">
                <form class="contact-form" action="#" method="POST">
                    @csrf
                    <h3>اطلب عرضاً توضيحياً</h3>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="first_name">الاسم الأول</label>
                            <input type="text" id="first_name" name="first_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label for="last_name">الاسم الأخير</label>
                            <input type="text" id="last_name" name="last_name" class="form-control" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="email">البريد الإلكتروني</label>
                        <input type="email" id="email" name="email" class="form-control" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">رقم الهاتف</label>
                        <input type="tel" id="phone" name="phone" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="company">اسم الشركة</label>
                        <input type="text" id="company" name="company" class="form-control">
                    </div>
                    
                    <div class="form-group">
                        <label for="message">الرسالة</label>
                        <textarea id="message" name="message" class="form-control" rows="4"></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-block">
                        <i class="fas fa-paper-plane"></i>
                        إرسال
                    </button>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection
