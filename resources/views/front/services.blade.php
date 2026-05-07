@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
     
 <div class="heading">
    <!-- End Page Title -->

     <!-- Services Section -->
     <section id="services" class="services section">

<!-- Section Title -->
<div class="container section-title" data-aos="fade-up">
  <h1>أنواع الخدمات</h1>
  <p> أهلا وسهلا في صفحات الخدمات</p>
</div><!-- End Section Title -->

<div class="container">

  <div class="row gy-4">
@foreach($data as $item)
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
      <div class="service-item  position-relative">
        <div class="text-center">
         <img src="service_image/{{$item->se_image}}" width=200px height=180px alt="">
        
       
          <h3>{{$item->se_title}} </h3>
        
        <p>{{$item->se_desc}}</p>
        <a class="btn btn-danger mt-4" href="{{url('add_uservice',$item->id)}}">طلب الخدمة</a>
        </div>
      </div>
    </div><!-- End Service Item -->
@endforeach
   

  

  </div>

</div>

</section><!-- /Services Section -->
</div>
</div>
</main>
@include('front.footer')