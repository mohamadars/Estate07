@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>  اشتركات المكاتب</h1>
              <p class="mb-0">
منصة العقارات السوري يرحب بكم ، ويقدم لأصحاب المكاتب امكانية الاشتراك بالمنصة ضمن باقات الاشنراك حسب التالي            </p>
            </div>
          </div>
        </div>
      </div>
     
    </div><!-- End Page Title -->
    <!-- Agents Section -->
    <section id="agents" class="agents section">

      <div class="container">

        <div class="row gy-5">

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
            <div class="member">
              <div class="pic text-center">
                <img src="front/assets/img/yearly.png" class="img-fluid" alt="">
                        <a class="btn btn-warning mt-4 text-center p-3" href="{{url('/addoffice','12')}}"> صفحة الاشتراك بالخدمة</a>

            </div>
              
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="200">
            <div class="member">
              <div class="pic text-center"><img src="front/assets/img/month2.png" class="img-fluid" alt="">
                                    <a class="btn btn-success mt-4 text-center p-3" href="{{url('/addoffice','6')}}"> صفحة الاشتراك بالخدمة</a>

            </div>
             
              
            </div>
          </div><!-- End Team Member -->

          <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="300">
            <div class="member">
              <div class="pic text-center"><img src="front/assets/img/moth3.png" class="img-fluid" alt="">
                                    <a class="btn btn-primary mt-4 text-center p-3" href="{{url('/addoffice','3')}}"> صفحة الاشتراك بالخدمة</a>

            </div>
      
              
            </div>
          </div><!-- End Team Member -->

        </div>

      </div>

    </section><!-- /Agents Section -->


</main>
@include('front.footer')
