<base href="/public">
@include('front.header')

<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
          <div class="row d-flex justify-content-center text-center">
            <div class="col-lg-8">
              <h1>صفحة المكتب : {{Auth::user()->name}}</h1>
              <td><a href="{{ url('admin_login') }}" class="btn btn-primary">Admin Dashborad Login</a></td>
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
                  
        
                          <div class="row gy-2">
                                  <!-- customer info -->
                                  <div class="col-md-4">
                                     <img src="de_images/add_office.jpg" alt="">
                                          
                                  </div>
                                  <!-- customer order -->
                                  <div class="col-md-8">
                                <table class="table table-striped">
                                  <tr>
                                   
                                    <th>office</th>
                                    <th>Register</th>
                                    <th>Start</th>
                                    <th>End</th>
                                    <th>Status</th>
                                    <th>Paid</th>
                                    <th>Make payment</th>
                                    <th>Delete </th>
                                  </tr>
                                  @foreach($of_data as $order)
                                  <tr>
                                 
                                   
                                   
                                    <td>{{$order->o_name}}</td>

                                      <td>{{$order->o_regtype}}</td>
                                   
                                   <td>{{$order->o_start}}</td>
                                   <td>{{$order->o_end}}</td>
                                   <td>{{$order->o_status}}</td>
                                    <td>{{$order->o_paid}}</td>
                                    
                                  
                                    <td><a href="{{ url('make_of_pay',$order->id) }}" class="btn btn-warning">Payment</a></td>
                                    <td><a href="{{ url('delete_of_order',$order->id) }}" class="btn btn-danger">Delete</a></td>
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
