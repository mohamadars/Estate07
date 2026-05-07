<base href="/public">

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
                <h1>Show Office Orders</h1>
                <table class='table'>
                    <tr>
                        <td>order Id</td>
                        <td>Owner</td>
                        <td>Subscription</td>
                        <td>Start</td>
                        <td>End</td>
                        <td>Status</td>
                        <td>Paid</td>
                        <td>Action</td>
                        <td>Action</td> 
                    </tr>

                  @foreach($of_data as $item)

                  <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->o_name}}</td>
                        <td>{{$item->o_regtype}}</td>
                        <td>{{$item->o_start}}</td>
                        <td>{{$item->o_end}}</td>
                       
                        <td>{{$item->o_status}}</td>
                        <td>{{$item->o_paid}}</td>
                        <td><a href="{{ url('active_office',$item->id) }}" class="btn btn-danger">Active</a></td>
                        <td><a href="{{ url('pay_office',$item->id) }}" class="btn btn-warning">paid</a></td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('admin.footer')