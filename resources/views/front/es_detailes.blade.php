<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>صفحة عقارات الإيجار</h1>
              
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
 <!-- Real Estate Section -->
 <section id="real-estate" class="real-estate section">

<div class="container">

  <div class="row gy-4">
   
<!-- 1 -->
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
    </div>
  <!-- end1 -->
  <!-- 2 -->
  <div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100"  style="direction:rtl">
     <h2 style="text-align:center;padding:15px;background:green;color:white">تفاصيل العرض</h2>
     <table class="table table-striped">
      <tr>
      <th>رقم العرض</th>
        <td>{{$item->id}}</td>
        
      </tr>
      <tr>
      <th>اسم العرض</th>
        <td>{{$item->es_title}}</td>
        
      </tr>
      <tr>
      <th> نوع العرض</th>
      <td>{{$item->es_type}}</td>
        
      </tr>
      <tr>
      <th> المطلوب</th>
      <td>{{$item->es_action_type}}</td>
       
      </tr>
      <tr>
      <th>مواصفات العرض</th>
      <td>{{$item->es_desc}}</td>
        
      </tr>
      <tr>
      <th>سعر العرض</th>
      <td>{{$item->es_price}}</td>
        
      </tr>
      <tr>
      <th>المنطقة</th>
      <td>{{$item->es_address}}</td>
       
      </tr>
      <tr>
      <th>المكتب العقاري</th>
      <td>{{$item->es_price}}</td>
        
      </tr>

     </table>
  </div>
  <!-- end 2 -->
<!-- 3 -->
<div class="col-xl-4 col-md-6" data-aos="fade-up" data-aos-delay="100"  style="direction:rtl">
     <h2 style="text-align:center;padding:15px;background:green;color:white"> طلب مشاهدة</h2>
     <table class="table table-striped">
   
      <tr>
      <th>اسم العرض</th>
        <td>{{$item->es_title}}</td>
        
      </tr>
      <tr>
      <th>  المكتب المسؤول</th>
      <td>{{$data->de_title}}</td>
        
      </tr>
      <tr>
      <img src="de_images\{{$data->de_image}}" alt="" style="width:150px;height:150px;border-radius:50%;display:block;margin:auto;padding:5px">
        
      </tr>

      <tr>
      <th> الغنوان</th>
      <td>{{$data->de_address}}</td>
       
      </tr>
      <tr>
      <th> الهاتف</th>
      <td>{{$data->de_phone}}</td>
        
      </tr>
     
     
    
       
     
     

     </table>
     <a href="{{url('add_order',$item->id)}}" class="btn btn-danger">طلب مشاهدة</a>
  </div>
<!-- end 3 -->
  </div>

</div>

</section><!-- /Real Estate Section -->

</main>
@include('front.footer')
