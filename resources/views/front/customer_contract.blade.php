<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>  العقود المنفذة </h1>
              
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
                                    <th>الشقة</th>
                                    <th>المساحة</th>
                                    <th>المكتب</th>
                                    <th>الزبون</th>
                                    <th>من</th>
                                    <th>إلى</th>
                                    <th>المبلغ</th>
                                   <th>حالة العقد</th>
                                   <th> دفع اونلاين </th>
                                   <th> دفع مباشر </th>
                                  <th>مشاهدة العقد </th>
                                      <th>طباعة العقد </th>
                                  </tr>
                                  @foreach($contract as $order)
                                  <tr>
                                   <td>{{$order->es_title}}</td>
                                   <td>{{$order->es_area}}</td>
                                    <td>{{$order->d_name}}</td>
                                     
                                   
                                    <td>{{$order->c_name}}</td>
                                    <td>{{$order->c_start}}</td>
                                    <td>{{$order->c_end}}</td>
                                  <td>{{$order->c_cost}}</td>
                                  <td>{{$order->active}}</td>
                                  @if($order->active=="مفعل")
                              <td><a href="{{ url('stripe',$order->c_cost) }}" class="btn btn-secondary disabled"> دفع اونلاين</a></td>
                              <td><a href="{{ url('pay_trans',$order->id) }}" class="btn btn-secondary disabled"> دفع حوالة</a></td>
                                  @else
                                    <td><a href="{{ url('stripe',$order->c_cost) }}" class="btn btn-warning"> دفع اونلاين</a></td>
                              <td><a href="{{ url('pay_trans',$order->id) }}" class="btn btn-primary"> دفع حوالة</a></td>
                              


                                  @endif
                                    <td><a href="{{ url('view_contract',$order->id) }}" class="btn btn-danger">مشاهدة العقد</a></td>
                                    <td><a href="{{ url('view_contract_pdf',$order->id) }}" class="btn btn-success">طباعة العقد</a></td>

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
