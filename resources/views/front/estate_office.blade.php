@include('front.header')

<main class="main">
<div class="page-title" data-aos="fade">
<div class="heading">


 <!-- Agents Section -->
 <section id="agents" class="agents section">

<!-- Section Title -->
<div class="container section-title" data-aos="fade-up">
  <h1>مكاتب الشركة العقارية</h1>
  <p></p>
</div><!-- End Section Title -->

<div class="container">

  <div class="row gy-5">
@foreach($data as $item)
    <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
      <div class="member">
        <div class="pic"><img style="height:300px" src="de_images\{{$item->de_image}}" class="img-fluid" alt=""></div>
        <div class="member-info">
          <h4> {{$item->de_title}}</h4>
          <span>{{$item->de_desc}}</span>
          <span>{{$item->de_phone}} - {{$item->de_email}}</span>
          <span>{{$item->de_address}}</span>
          <br>
          <span><a href="{{url('show_de_estate',$item->id)}}" class="btn btn-sm btn-success">عقارات المكتب</a></span>
          <div class="social">
            <a href=""><i class="bi bi-twitter-x"></i></a>
            <a href=""><i class="bi bi-facebook"></i></a>
            <a href=""><i class="bi bi-instagram"></i></a>
            <a href=""><i class="bi bi-linkedin"></i></a>
          </div>
        </div>
      </div>
    </div><!-- End Team Member -->
    @endforeach

   

  </div>

</div>

</section><!-- /Agents Section -->
</div>
</div>

</main>
@include('front.footer')
