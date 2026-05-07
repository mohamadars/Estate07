@include('admin.header')

@include('admin.sidebar1')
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
                <h1> Show Services</h1>
                <table class='table'>
                    <tr>
                        <td>title</td>
                        <td>Desc</td>
                        <td>Price</td>
                        <td>Image</td>
                        <td>Action</td>
                        <td>Action</td> 
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->se_title}}</td>
                       
                        <td>{{$item->se_desc}}</td>
                       
                        <td>{{$item->se_price}}</td>
                        <td><a href="service_image/{{$item->se_image}}"> <img src="service_image/{{$item->se_image}}" width="60px" height="60px" alt=""> </a>  </td>
                        <td><a href="{{ url('delete_services',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        <td><a href="{{ url('edit_service',$item->id) }}" class="btn btn-warning">Edit</a></td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('admin.footer')