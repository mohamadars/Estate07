@include('support_admin.header')

@include('support_admin.sidebar1')
 <!-- partial -->
 <div class="main-panel">
          <div class="content-wrapper">
            

            <div class="row">
            <div class="col-4  ">
              {{-- alert message --}}
              @if(session()->has('message'))
             <div class="alert alert-success">
              {{ session()->get('message') }}
             </div>

              @endif
            </div>
         <br>
         <div class="row">
                <h1>Show All Estates</h1>
                 <br>
<!--                <a href="{{ url('view_estate_pdf') }}" class="btn btn-outline-danger">طباعة المكاتب</a>
 -->                <br>
                <table class='table'>
                    <tr>
                        <td>title</td>
                        <td>area</td>
                        <td>Type</td>
                        <td>Action</td>
                        <td>Desc</td>
                        <td>Price</td>
                        <td>Image</td>
                      
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->es_title}}</td>
                        <td>{{$item->area_id}}</td>
                        <td>{{$item->es_type}}</td>
                        <td>{{$item->es_action_type}}</td>
                        <td>{{$item->es_desc}}</td>
                       
                        <td>{{$item->es_price}}</td>
                        <td><a href="es_images/{{$item->es_image}}"> <img src="es_images/{{$item->es_image}}" width="60px" height="60px" alt=""> </a>  </td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')