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
                <h1> عرض  طلبات الخدمات</h1>
                <table class='table'>
                    <tr>
                        <td>Title</td>
                        <td>Desc</td>
                        <td>price</td>
                        <td>user</td>
                        <td>Status</td>
                       <td>Action</td>
                        <td>Action</td>
                    
                    </tr>

                  @foreach($data as $item)

                  <tr>
                       
               <td>{{$item->os_title}}</td>
               <td>{{$item->os_desc}}</td>
               <td>{{$item->os_price}}</td>
               <td>{{$item->user_id}}</td>
               <td>{{$item->os_status}}</td>
              <td><a href="{{ url('delete_service_order',$item->id) }}" class="btn btn-danger">Delete</a></td>
              <td><a href="{{ url('change_service_order',$item->id) }}" class="btn btn-warning">Active</a></td>

                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')