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
                <h1> Show Complains</h1>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        <td>Email</td>
                        <td>Subject</td>
                        <td>Message</td>
                         <td>Status</td>
                        <td>Action</td>
                          <td>Action</td>
                     
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                       
                        <td>{{$item->email}}</td>
                       
                        <td>{{$item->subject}}</td>
                        <td>{{$item->complain}}</td>
                         <td>{{$item->status}}</td>
                        <td><a href="{{ url('delete_complain',$item->id) }}" class="btn btn-danger">Delete</a></td>
                        <td><a href="{{ url('change_complain',$item->id) }}" class="btn btn-success">accomplish</a></td>

                      </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')