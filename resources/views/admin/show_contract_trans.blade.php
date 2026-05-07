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
                <h1>Show Contract Trasnaction</h1>
                <table class='table'>
                    <tr>
                        <td>id</td>
                        <td>contract ID</td>
                        <td>Office</td>
                        <td>Amount</td>
                        <td>Image</td>
                        
                       
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->id}}</td>
                        <td>{{$item->contract_id}}</td>
                        <td>{{$item->office}}</td>
                        <td>{{$item->amount}}</td>
                        
                       
                        
                        <td><a href="pay_images/{{$item->Image}}"> <img src="pay_images/{{$item->Image}}" width="60px" height="60px" alt=""> </a>  </td>

                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
@include('admin.footer')