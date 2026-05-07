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
                <h1>Show Dealer</h1>
                 <br>
               <a href="{{ url('view_dealer_pdf') }}" class="btn btn-outline-danger">طباعة المكاتب</a>
                <br>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        <td>Owner</td>
                        <td>Email</td>
                        <td>Address</td>
                        <td>Desc</td>
                        <td>Phone</td>
                        <td>Image</td>
                       
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->de_title}}</td>
                        <td>{{$item->de_owner}}</td>
                        <td>{{$item->de_email}}</td>
                        <td>{{$item->de_address}}</td>
                        <td>{{$item->de_desc}}</td>
                       
                        <td>{{$item->de_phone}}</td>
                        <td><a href="de_images/{{$item->de_image}}"> <img src="de_images/{{$item->de_image}}" width="60px" height="60px" alt=""> </a>  </td>
                   </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')