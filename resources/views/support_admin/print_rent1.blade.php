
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
                <h1>عقارات الإيجارات</h1>
                 <br>
                <br>
                <table class='table'>
                    <tr>
                        <td>title</td>
                        <td>area</td>
                        <td>Type</td>
                        <td>Action</td>
                        <td>Desc</td>
                        <td>Price</td>
                      
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->es_title}}</td>
                        <td>{{$item->area_id}}</td>
                        <td>{{$item->es_type}}</td>
                        <td>{{$item->es_action_type}}</td>
                        <td>{{$item->es_desc}}</td>
                       
                        <td>{{$item->es_price}}</td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
