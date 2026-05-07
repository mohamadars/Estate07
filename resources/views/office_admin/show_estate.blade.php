@include('office_admin.header')

@include('office_admin.sidebar1')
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
                <h1>Show Estates</h1>
                <table class='table'>
                    <tr>
                        <td>title</td>
                        <td>area</td>
                        <td>Type</td>
                        <td>Action</td>
                        <td>Desc</td>
                        <td>Price</td>
                        <td>Image</td>
                        <td>Action</td>
                        <td>Action</td> 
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
                        <td><a href="{{ url('delete_dealer',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        <td><a href="{{ url('edit_dealer',$item->id) }}" class="btn btn-warning disable">Edit</a></td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('office_admin.footer')