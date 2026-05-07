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
          
                <h1>Office Admin Dashboard</h1>
                @foreach ($data1 as $item)
                <div class="col-3  ">

                        <td><a href=""> <img src="de_images/{{$item->de_image}}" width="60px" height="60px" alt=""> </a>  </td>
                </div>
                <div class="col-9  ">
                 <table class='table'>
                    <tr>
                        <td>Name</td>
                        <td>Owner</td>
                        <td>Email</td>
                        <td>Address</td>
                        <td>Desc</td>
                        <td>Phone</td>
                        <td>Action</td>
                    </tr>

                  @foreach($data1 as $item2)

                  <tr>
                        <td>{{$item2->de_title}}</td>
                        <td>{{$item2->de_owner}}</td>
                        <td>{{$item2->de_email}}</td>
                        <td>{{$item2->de_address}}</td>
                        <td>{{$item2->de_desc}}</td>
                       
                        <td>{{$item2->de_phone}}</td>
                        <td><a href="{{ url('edit_dealer1',$item2->id) }}" class="btn btn-warning">Edit</a></td>
                    </tr>

                  @endforeach

                  
                </table>
                </div>
                @endforeach
               

                  
              

</div>
</div>
</div>
@include('office_admin.footer')