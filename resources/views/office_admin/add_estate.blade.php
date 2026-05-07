@include('office_admin.header')

@include('office_admin.sidebar1')
 <!-- partial -->
 <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
            <br>
    <div class="col-12 offset-3">
        
    @if(session()->has('message'))
    <div class="alert alert-success">
       {{ session()->get('message') }}
    </div>
    @endif
</div>
    <br> 
                

     

   




     
           <h1>Add Estate</h1>
         
           <form action="{{ url('/add_estate_data1') }}" method="post" enctype="multipart/form-data">
             @csrf

       <div class="form-group">
                <label for="title">Dealer:</label>
                <select name="es_dealer" id="" class="form-select text-dark">
                        @foreach($dealer_data as $data)
                        <option value="{{$data->id}}">{{$data->de_title}}</option>
                        @endforeach
                    </select>
               
              </div>
              
               <div class="form-group">
                 <label for="title">Title:</label>
                 <input type="text" class="form-control text-light" name="es_title" placeholder="Enter title" id="title">
               </div>

               <div class="form-group">
                <label for="title">Descriptions:</label>
                <input type="text" class="form-control text-light" name="es_desc" placeholder="Enter Desc" id="title">
              </div>
              <div class="form-group">
                <label for="title">Area:</label>
                <input type="text" class="form-control text-light" name="es_area" placeholder="Enter Desc" id="title">
              </div>
              <div class="form-group">
                <label for="title">Address:</label>
                <input type="text" class="form-control text-light" name="es_address" placeholder="Enter Desc" id="title">
              </div>
                    
              <div class="form-group">
                <label for="title">Type:</label>
                <select name="es_type" id="" class="form-select text-dark">

                <option value="شقة أرضي">شقة </option>
                <option value="شقة سويت">شقة سويت</option>
                <option value="فيلا ">فيلا</option>
                <option value=" مزرعة">مزرعة</option>
                <option value="محل ">محل </option>
                     
                    </select>
              </div>
              <div class="form-group">
                <label for="title">Action:</label>
                <select name="es_action" id="" class="form-select text-dark">

                <option value="إيجار ">إيجار </option>
                <option value=" بيع">بيع </option>
       
                     
                    </select>
              </div>
              <div class="form-group">
                <label for="title">Price:</label>
                <input type="text" class="form-control text-light" name="es_price" placeholder="Enter Desc" id="title">
              </div>
              <div class="form-group">
                <label for="title">Discount:</label>
                <input type="text" class="form-control text-light" name="es_discount" placeholder="Enter Desc" id="title">
              </div>
              


               <div class="form-group">
                 <label for="image">Image :</label>
                 <input type="file" class="form-control text-light" name="es_image" placeholder="Enter image" id="image">
               </div>
 
             
 
 
               <button type="submit" class="btn btn-primary">Add Esate</button>
         </form>
         <br>
         <br>
 








        {{-- end     --}}

          </div>
    </div>
               
                

</div>
</div>
</div>
@include('office_admin.footer')