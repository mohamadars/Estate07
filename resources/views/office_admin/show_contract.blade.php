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
                <h1> عرض العقود</h1>
                <table class='table'>
                    <tr>
                        <td>order</td>
                        <td>Dealer</td>
                        <td>Customer</td>
                        <td>Estate</td>
                        <td>Type</td>
                     
                        <td>Contract</td>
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
                       
                       
                        <td>{{$item->contract}}</td>
                        <td><a href="{{ url('delete_order',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        @if($item->contract=="no")
                        <td><a href="{{ url('start_contract',$item->id) }}" class="btn btn-warning">Start Contract</a></td>
                        @else
                        <td><a href="{{ url('end_contract',$item->id) }}" class="btn btn-primary">End Contract</a></td>

                        @endif
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('office_admin.footer')