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
                <h1>طلبات الإيجارات</h1>
                <table class='table'>
                    <tr>
                        <td>order</td>
                        <td>Dealer</td>
                        <td>Customer</td>
                        <td>Estate</td>
                        <td>Type</td>
                        <td>valuable</td>
                        <td>Accomplish</td>
                        <td>Action</td>
                        <td>Action</td> 
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->id}}</td>

                        @foreach($dealer_data as $d)
                        @if($d->id==$item->dealer_id)
                        <td>{{$d->de_title}}</td>
                        @endif
                        @endforeach
                         <!-- customer -->
                         @foreach($user_data as $u)
                        @if($u->id==$item->user_id)
                        <td>{{$u->name}}</td>
                        @endif
                        @endforeach

                        <!-- estate -->
                        @foreach($estate_data as $es)
                        @if($es->id==$item->estate_id)
                        <td>{{$es->es_title}}</td>
                        @endif
                        @endforeach



                        <td>{{$item->action_type}}</td>
                       
                        <td>{{$item->valuable}}</td>
                        <td>{{$item->accomplish}}</td>
                        <td><a href="{{ url('delete_order',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        @if($item->accomplish=="no")
                        <td><a href="{{ url('change_status',$item->id) }}" class="btn btn-warning">Deactive</a></td>
                        @else
                        <td><a href="{{ url('change_status_down',$item->id) }}" class="btn btn-primary">Active</a></td>

                        @endif
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')