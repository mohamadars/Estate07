<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>الخدمات المطلوبة</h1>
              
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
                  
        
                          <div class="row gy-4">
                                  <!-- customer info -->
                                  
 
                                          
                               
                                  <!-- customer order -->
                                  <div class="col-md-12">
                                <table class="table table-striped">
                                  <tr>
                                    <th>الخدمة</th>
                                    <th>الوصف</th>
                                    <th>السعر</th>
                                    <th>الحالة</th>
                                     <th>الحذف</th>
                                
                                  </tr>
                                  @foreach($os_data as $order)
                                  <tr>
                                   <td>{{$order->os_title}}</td>
                                   <td>{{$order->os_desc}}</td>
                                    <td>{{$order->os_price}}</td>
                                     <td>{{$order->os_status}}</td>
                                     
                                    <td><a href="{{ url('del_oservices',$order->id) }}" class="btn btn-danger">حذف الخدمة</a></td>

                                  </tr>
                                  @endforeach
                                </table>
                                  </div>

                          
                  
                



          </div>

  </div>
</div>
</section>
</main>
@include('front.footer')
