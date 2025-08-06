<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>روافد النمو للمقاولات العامة</title>
    <!-- Bootstrap 5 RTL -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        :root {
            --primary-color: #2c3e50;
            --secondary-color: #e67e22;
            --light-color: #ecf0f1;
            --dark-color: #34495e;
        }
        
        body {
            font-family: 'Tajawal', sans-serif;
            background-color: #f9f9f9;
        }
        
        .navbar {
            background-color: rgba(255, 255, 255, 0.95);
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        
        .hero-section {
            background: linear-gradient(rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.7)), url('https://placehold.co/1920x1080') no-repeat center center;
            background-size: cover;
            color: white;
            padding: 180px 0;
        }
        
        .section-title {
            position: relative;
            margin-bottom: 50px;
            color: var(--primary-color);
        }
        
        .section-title:after {
            content: '';
            position: absolute;
            right: 0;
            bottom: -15px;
            width: 70px;
            height: 3px;
            background-color: var(--secondary-color);
        }
        
        .service-card {
            border-radius: 10px;
            overflow: hidden;
            transition: all 0.3s;
            border: none;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 30px;
        }
        
        .service-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 30px rgba(0, 0, 0, 0.2);
        }
        
        .service-icon {
            font-size: 2.5rem;
            color: var(--secondary-color);
        }
        
        .project-card {
            position: relative;
            overflow: hidden;
            border-radius: 10px;
            margin-bottom: 30px;
        }
        
        .project-card img {
            transition: all 0.5s;
        }
        
        .project-card:hover img {
            transform: scale(1.1);
        }
        
        .project-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(46, 204, 113, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            opacity: 0;
            transition: all 0.3s;
        }
        
        .project-card:hover .project-overlay {
            opacity: 1;
        }
        
        footer {
            background-color: var(--primary-color);
            color: white;
            padding: 60px 0 20px;
        }
        
        .footer-links a {
            color: var(--light-color);
            text-decoration: none;
            margin-left: 15px;
            transition: all 0.3s;
        }
        
        .footer-links a:hover {
            color: var(--secondary-color);
        }
        
        @media (max-width: 768px) {
            .hero-section {
                padding: 120px 0;
            }
        }
    </style>
</head>
<body>
    <!-- شريط التنقل -->
    <nav class="navbar navbar-expand-lg navbar-light fixed-top">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">
                <span style="color: var(--secondary-color);">روافد</span> النمو
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="index.html">الرئيسية</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="about.html">عن الشركة</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="services.html">خدماتنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="projects.html">مشاريعنا</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="contact.html">اتصل بنا</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- القسم الرئيسي -->
    <header class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">روافد النمو للمقاولات العامة</h1>
            <p class="lead mb-5">نحو بناء مستقبل أفضل مع حلول إنشائية متكاملة بمعايير الجودة العالمية</p>
            <a href="contact.html" class="btn btn-primary btn-lg px-4 me-2">اطلب خدمة</a>
            <a href="projects.html" class="btn btn-outline-light btn-lg px-4">تصفح المشاريع</a>
        </div>
    </header>

    <!-- قسم الخدمات -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title d-inline-block">خدماتنا المميزة</h2>
            </div>
            
            <div class="row">
                  @foreach($projects as $project)
                <div class="col-md-4">
                
                    <div class="card service-card h-100">
                           
                        <img src="{{ Voyager::image($project->imag) }}" class="card-img-top" alt="مشروع بناء عالي الجودة مع عمال محترفين يستخدمون معدات حديثة">
                        <div class="card-body text-center">
                            <div class="service-icon mb-3">
                                <i class="bi bi-building"></i>
                            </div>
                            <h4 class="card-title">{{$project->trait}}</h4>
                            <p class="card-text">{{$project->detels}}</p>
                        </div>
                    </div>
                   
                </div>
                 @endforeach
    </section>

    <!-- قسم الشركة -->
    <section class="py-5 bg-light">
        <div class="container py-5">
            <div class="row align-items-center">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title d-inline-block mb-4">روافد النمو</h2>
                    <p class="lead">شركة متخصصة في مجال المقاولات العامة تأسست على أسس راسخة من الخبرة والاحترافية.</p>
                    <p>نقدم حلولا متكاملة في مجال البناء والتشييد، بدءاً من التصميم وحتى التسليم النهائي، مع الالتزام بأعلى معايير الجودة والسلامة.</p>
                    <div class="row mt-4">
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary p-2 rounded-circle me-3">
                                    <i class="bi bi-check2 text-white"></i>
                                </div>
                                <h5 class="mb-0">الجودة</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary p-2 rounded-circle me-3">
                                    <i class="bi bi-check2 text-white"></i>
                                </div>
                                <h5 class="mb-0">الدقة</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary p-2 rounded-circle me-3">
                                    <i class="bi bi-check2 text-white"></i>
                                </div>
                                <h5 class="mb-0">الموثوقية</h5>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="d-flex align-items-center mb-3">
                                <div class="bg-primary p-2 rounded-circle me-3">
                                    <i class="bi bi-check2 text-white"></i>
                                </div>
                                <h5 class="mb-0">الابتكار</h5>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <img src="https://placehold.co/600x400" class="img-fluid rounded shadow-lg" alt="فريق عمل محترف في اجتماع بمساحة مكتبية عصرية">
                </div>
            </div>
        </div>
    </section>

    <!-- قسم المشاريع -->
    <section class="py-5">
        <div class="container py-5">
            <div class="text-center mb-5">
                <h2 class="section-title d-inline-block">مشاريعنا الحديثة</h2>
            </div>
            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="مشروع سكني فاخر بتصميم عصري وألوان ناعمة">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="مركز تجاري كبير مع واجهة زجاجية عصرية">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="فيلا فاخرة بمساحات خضراء وتصميم كلاسيكي">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="مبنى إداري بتصميم عصري وإضاءة ليلية مذهلة">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="مجمع سكني متكامل مع مرافق مشتركة ومساحات خضراء">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="project-card">
                        <img src="https://placehold.co/600x400" class="img-fluid" alt="مستشفى متكامل بتصميم عصري وبنية تحتية متطورة">
                        <div class="project-overlay">
                            <button class="btn btn-outline-light">عرض التفاصيل</button>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-5">
                <a href="projects.html" class="btn btn-outline-primary px-4">عرض جميع المشاريع</a>
            </div>
        </div>
    </section>

    <!-- قسم الإحصائيات -->
    <section class="py-5 bg-primary text-white">
        <div class="container py-5">
            <div class="row text-center">
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">+150</h2>
                    <p class="lead">مشروع مكتمل</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">+50</h2>
                    <p class="lead">عميل راضٍ</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">+10</h2>
                    <p class="lead">سنوات خبرة</p>
                </div>
                <div class="col-md-3">
                    <h2 class="display-4 fw-bold">24/7</h2>
                    <p class="lead">دعم فني</p>
                </div>
            </div>
        </div>
    </section>

    <!-- قسم اتصل بنا -->
    <section class="py-5">
        <div class="container py-5">
            <div class="row">
                <div class="col-lg-6 mb-5 mb-lg-0">
                    <h2 class="section-title d-inline-block mb-4">تواصل معنا</h2>
                    <p class="mb-5">نحن هنا للإجابة على جميع استفساراتك وتقديم استشارات مجانية لمشاريعك القادمة.</p>
                    <div class="d-flex mb-4">
                        <div class="me-4">
                            <i class="bi bi-geo-alt-fill fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h5>العنوان</h5>
                            <p>المملكة العربية السعودية، الرياض</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-4">
                            <i class="bi bi-telephone-fill fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h5>اتصل بنا</h5>
                            <p>+966 12 345 6789</p>
                        </div>
                    </div>
                    <div class="d-flex mb-4">
                        <div class="me-4">
                            <i class="bi bi-envelope-fill fs-3 text-primary"></i>
                        </div>
                        <div>
                            <h5>البريد الإلكتروني</h5>
                            <p>info@rawafed.com</p>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="card shadow">
                        <div class="card-body p-4">
                            <form>
                                <div class="mb-3">
                                    <input type="text" class="form-control" placeholder="الاسم بالكامل">
                                </div>
                                <div class="mb-3">
                                    <input type="email" class="form-control" placeholder="البريد الإلكتروني">
                                </div>
                                <div class="mb-3">
                                    <input type="tel" class="form-control" placeholder="رقم الهاتف">
                                </div>
                                <div class="mb-3">
                                    <textarea class="form-control" rows="5" placeholder="رسالتك"></textarea>
                                </div>
                                <button type="submit" class="btn btn-primary w-100">إرسال الرسالة</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- تذييل الصفحة -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h4 class="mb-4">
                        <span style="color: var(--secondary-color);">روافد</span> النمو
                    </h4>
                    <p>شركة متخصصة في مجال المقاولات العامة وخدمات البناء والتشييد بمعايير الجودة العالمية.</p>
                    <div class="mt-4">
                        <a href="#" class="text-white me-2"><i class="bi bi-facebook fs-5"></i></a>
                        <a href="#" class="text-white me-2"><i class="bi bi-twitter fs-5"></i></a>
                        <a href="#" class="text-white me-2"><i class="bi bi-instagram fs-5"></i></a>
                        <a href="#" class="text-white"><i class="bi bi-linkedin fs-5"></i></a>
                    </div>
                </div>
                <div class="col-lg-2 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">الروابط</h5>
                    <div class="footer-links d-flex flex-column">
                        <a href="index.html">الرئيسية</a>
                        <a href="about.html">عن الشركة</a>
                        <a href="services.html">خدماتنا</a>
                        <a href="projects.html">مشاريعنا</a>
                        <a href="contact.html">اتصل بنا</a>
                    </div>
                </div>
                <div class="col-lg-3 col-md-6 mb-4 mb-md-0">
                    <h5 class="mb-4">الخدمات</h5>
                    <div class="footer-links d-flex flex-column">
                        <a href="#">المقاولات العامة</a>
                        <a href="#">التصميم الداخلي</a>
                        <a href="#">الصيانة والتشغيل</a>
                        <a href="#">استشارات هندسية</a>
                        <a href="#">الإشراف الإنشائي</a>
                    </div>
                </div>
                <div class="col-lg-3">
                    <h5 class="mb-4">النشرة البريدية</h5>
                    <p>اشترك في نشرتنا البريدية لتصلك آخر أخبارنا وعروضنا.</p>
                    <div class="d-flex">
                        <input type="email" class="form-control rounded-0" placeholder="بريدك الإلكتروني">
                        <button class="btn btn-secondary rounded-0"><i class="bi bi-send"></i></button>
                    </div>
                </div>
            </div>
            <hr class="mt-5 mb-4" style="border-color: rgba(255,255,255,0.1);">
            <div class="row align-items-center">
                <div class="col-md-6 mb-3 mb-md-0">
                    <p class="mb-0">© 2023 روافد النمو. جميع الحقوق محفوظة.</p>
                </div>
                <div class="col-md-6 text-md-end">
                    <div class="footer-links">
                        <a href="#" class="me-3">سياسة الخصوصية</a>
                        <a href="#">الشروط والأحكام</a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Arabic Font -->
    <link href="https://fonts.googleapis.com/css2?family=Tajawal:wght@400;500;700&display=swap" rel="stylesheet">
</body>
</html>

