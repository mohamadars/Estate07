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
                <br>
               <a href="{{ url('view_complain_pdf') }}" class="btn btn-outline-danger p-3">طباعة  الشكاوي</a>
                <br>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        <td>Email</td>
                        <td>Subject</td>
                        <td>Message</td>
                      
                     
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                       
                        <td>{{$item->email}}</td>
                       
                        <td>{{$item->subject}}</td>
                        <td>{{$item->complain}}</td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('support_admin.footer')