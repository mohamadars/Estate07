<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>صفحة البحث عن عقارات الإيجار</h1>
              
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
 <!-- Real Estate Section -->
 <section id="real-estate" class="real-estate section">

<div class="container">

  <div class="row gy-4">
    
  <div class="col-lg-12">
            <form action="{{ url('/do_search') }}" method="post"  >
            
             @csrf
 
            <div class="row gy-4">

                <div class="col-md-4">
                         <label for="" >Select Type : </label>
                          <select name="type" id="" class="form-control">
                                  <option value="شقة أرضي">شقة </option>
                                  <option value="شقة سويت">شقة سويت</option>
                                  <option value="فيلا ">فيلا</option>
                                  <option value=" مزرعة">مزرعة</option>
                                  <option value="محل ">محل </option>

                          </select>
                             <br>
                         <label for="" >Select Action : </label>
                          <select name="action" id="" class="form-control">
                            <option value="بيع">بيع</option>
                            <option value="إيجار">إيجار</option>
                          
                          </select>
                         <br>
                     <input type="submit" class="btn btn-primary" value="Serach Esate">
                </div>
                <div class="col-md-6">
                <img src="front/assets/img/office/es2.jpg" class="img-fluid" alt="">
                </div>

            </div>
            </form>
          </div>
@if($_POST)
<h2>نتائج البحث ل{{$type}}  و {{$action}}</h2>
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

@else
  <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
    <h2>No Result</h2>
</div>

@endif


  </div>

</div>

</section><!-- /Real Estate Section -->

</main>
@include('front.footer')
