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
                <h1>Show users</h1>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        
                        <td>Email</td>
                        <td>Address</td>
                        <td>type</td>
                        <td>Phone</td>
                        <td>Image</td>
                        <td>Action</td>
                        <td>Action</td> 
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                        
                        <td>{{$item->email}}</td>
                        <td>{{$item->address}}</td>
                        <td>{{$item->user_type}}</td>
                        <td>{{$item->mobile}}</td>
                        <td><a href="users_images/{{$item->user_image}}"> <img src="users_images/{{$item->user_image}}" width="60px" height="60px" alt=""> </a>  </td>
                        <td><a href="{{ url('delete_user',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        <td><a href="#" class="btn btn-warning">Edit</a></td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('admin.footer')