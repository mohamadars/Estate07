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
                <h1> عرض العقود الإيجار</h1>
                <table class='table'>
                    <tr>
                        <td>contract</td>
                        <td>Dealer</td>
                        <td>Customer</td>
                        <td>Estate</td>
                        <td>area</td>
                         <td>from</td>
                          <td>to</td>
                     
                        <td>cost</td>
                        <td>Action</td>
                    
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->id}}</td>
               <td>{{$item->d_name}}</td>
               <td>{{$item->c_name}}</td>
               <td>{{$item->es_title}}</td>
               <td>{{$item->es_area}}</td>
               <td>{{$item->c_start}}</td>
               <td>{{$item->c_end}}</td>
               <td>{{$item->c_cost}}</td>

                       
                      

                    



                        <td><a href="{{ url('delete_contract',$item->id) }}" class="btn btn-danger">Delete</a></td>
                    
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')