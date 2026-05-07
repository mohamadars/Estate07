<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>صفحة البيع والشراء</h1>
              <h2>{{$data_de->de_title}}  </h2>
              <p class="mb-0"> {{$data_de->de_desc}}</p>
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
 <!-- Real Estate Section -->
 <section id="real-estate" class="real-estate section">

<div class="container">

  <div class="row gy-4">
    @foreach($data as $item)

    <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
      <div class="card">
        <img src="es_images\{{$item->es_image}}" alt="" class="img-fluid">
        <div class="card-body">
          <span class="sale-rent">{{$item->es_type}} |{{$item->es_price}}</span>
          <h3><a href="{{url('es_detailes',$item->id)}}" class="stretched-link">{{$item->es_desc}}</a></h3>
          <div class="card-content d-flex flex-column justify-content-center text-center">
            <div class="row propery-info">
             
              <div class="col-4">الاسم</div>
              <div class="col">المساحة</div>
              <div class="col">النوع</div>
            </div>
            <div class="row">
              
              <div class="col-4">{{$item->es_title}}</div>
              <div class="col">{{$item->area_id}}</div>
              <div class="col">{{$item->es_type}}</div>
            </div>
          </div>
        </div>
      </div>
    </div><!-- End Property Item -->
    @endforeach
  

  </div>

</div>

</section><!-- /Real Estate Section -->

</main>
@include('front.footer')
