<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title> Estate Project </title>
  <meta name="description" content="">
  <meta name="keywords" content="">

  <!-- Favicons -->
  <link href="front/assets/img/favicon.png" rel="icon">
  <link href="front/assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="front/assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="front/assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="front/assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="front/assets/vendor/fontawesome-free/css/all.min.css" rel="stylesheet">
  <link href="front/assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="front/assets/css/main.css" rel="stylesheet">


</head>

<body class="index-page"> 

  <header id="header" class="header d-flex align-items-center fixed-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center justify-content-between">

      <a href="index.html" class="logo d-flex align-items-center">

        <h1 class="sitename">Estate<span>Syria</span></h1>
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="/" class="active">الصفحة الرئيسية</a></li>
          <li><a href="/about">عن الشركة</a></li>
                    <li><a href="/regoffice">الاشتراكات</a></li>

          <li><a href="/services">خدمات</a></li>
          <li><a href="/search"> بحث عن عقار</a></li>
          <li><a href="/buy">بيع وشراء</a></li>
          
          <li><a href="/rent">إيجارات</a></li>
          <li><a href="/offices">مكاتب عقارية</a></li>
                    <li><a href="/complain"> تقديم شكوى</a></li>

           
         <!--  <li><a href="/callus">اتصل بنا</a></li> -->
         
          
          
          
          @if(Route::has('login'))
               @auth
               <div class="dropdown">
                            <a href="#" class="dropdown-toggle " data-bs-toggle="dropdown" style="font-family: arabic2;"><small><i class="fa fa-home me-2"></i> لوحة تحكم</small></a>
                            <div class="dropdown-menu rounded">
                            <a href="{{url('show_customer')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-comment-alt me-2"></i>  صفحة الزبون</a>   
                            <a href="{{url('show_customer_contract')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-comment-alt me-2"></i>  عقود الزبون</a> 
                            <a href="{{url('show_customer_services')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-comment-alt me-2"></i>  خدمات الزبون</a> 

                            <a href="/user_profile" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-user-alt me-2"></i> ملف الزبون</a>
                                
                                <a href="{{url('change_pass')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-bell me-2"></i> تغير كلمة السر </a>
                             
                                <a href="{{url('logout')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fas fa-power-off me-2"></i>خروج</a>
                            </div>
                </div>
                <div class="dropdown">
                            <a href="#" class="dropdown-toggle " data-bs-toggle="dropdown" style="font-family: arabic2;"><small><i class="fa-solid fa-money-check-dollar p-3 m-2"></i>  قائمة الدفع</small></a>
                            <div class="dropdown-menu rounded">  <!-- <i class="fa-brands fa-cc-apple-pay"></i> -->
                            <a href="{{url('show_customer_contract')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fa-solid fa-money-bill-wave p-3"></i>   دفع حوالة مالية</a>   
                            <a href="{{url('show_customer_contract')}}" class="dropdown-item p-3" style="font-family: arabic2;"><i class="fa-brands fa-cc-apple-pay me-2 p-3"></i>  الدفع Online</a> 
  
                            </div>
                </div>
      
              <!--  <li><a href="/show_customer">{{Auth::user()->name}}</a></li> -->
               
               @else

               <li><a href="/login">دخول</a></li>
               <li><a href="/register">تسجيل</a></li>
                
                
                @endauth

                @endif

        
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>