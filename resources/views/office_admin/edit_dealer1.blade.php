<base href="/public">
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
                

     

   




     
           <h1>Edit Office Data</h1>
         
           <form action="{{ url('/edit_dealer_data1') }}" method="post" enctype="multipart/form-data">
             @csrf
               <div class="form-group">
                 <label for="title">Title:</label>
                 <input type="hidden" value="{{$data->id}}" name="de_id">
                 <input type="text" class="form-control text-light" value="{{$data->de_title}}" name="de_title" placeholder="Enter title" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Owner:</label>
                 <input type="text" class="form-control text-light" value="{{$data->de_owner}}" name="de_owner" placeholder="Enter Owner" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Mobile:</label>
                 <input type="text" class="form-control text-light" value="{{$data->de_phone}}" name="de_phone" placeholder="Enter Mobile" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Email:</label>
                 <input type="text" class="form-control text-light" value="{{$data->de_email}}" name="de_email" placeholder="Enter Email" id="title">
               </div>

               
              <div class="form-group">
                <label for="title">Address:</label>
                <input type="text" class="form-control text-light" value="{{$data->de_address}}" name="de_address" placeholder="Enter address" id="title">
              </div>
              <div class="form-group">
                 <label for="title">Descreption:</label>
                 <input type="text" class="form-control text-light" value="{{$data->de_desc}}" name="de_desc" placeholder="Enter Desc" id="title">
               </div>  
             
        
            
              


               <div class="form-group">
                 <label for="image">Image :</label>
                 <img src="de_images\{{$data->de_image}}" alt="" width=150px height=150px>
                 <input type="file" class="form-control text-light" value="{{$data->de_image}}" name="de_image2" placeholder="Enter image" id="image">
               </div>
 
             
 
 
               <button type="submit" class="btn btn-primary">Update Office</button>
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