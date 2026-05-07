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
                <h1>Show Support</h1>
                 <br>
               <a href="{{ url('view_user_pdf') }}" class="btn btn-outline-danger">طباعة الزبائن</a>

                <br>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        
                        <td>Email</td>
                        <td>Address</td>
                        <td>type</td>
                        <td>Phone</td>
                        <td>Image</td>
                        
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                        
                        <td>{{$item->email}}</td>
                        <td>{{$item->address}}</td>
                        <td>{{$item->user_type}}</td>
                        <td>{{$item->mobile}}</td>
                        <td><a href="users_images/{{$item->user_image}}"> <img src="users_images/{{$item->user_image}}" width="60px" height="60px" alt=""> </a>  </td>
                     
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')