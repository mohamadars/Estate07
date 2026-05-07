@include('admin.header')

@include('admin.sidebar1')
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
                

     

   




     
           <h1>Add Dealer</h1>
         
           <form action="{{ url('/add_dealer_data') }}" method="post" enctype="multipart/form-data">
             @csrf
               <div class="form-group">
                 <label for="title">Title:</label>
                 <input type="text" class="form-control text-light" name="de_title" placeholder="Enter title" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Owner:</label>
                 <input type="text" class="form-control text-light" name="de_owner" placeholder="Enter Owner" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Mobile:</label>
                 <input type="text" class="form-control text-light" name="de_phone" placeholder="Enter Mobile" id="title">
               </div>
               <div class="form-group">
                 <label for="title">Email:</label>
                 <input type="text" class="form-control text-light" name="de_email" placeholder="Enter Email" id="title">
               </div>

               
              <div class="form-group">
                <label for="title">Address:</label>
                <input type="text" class="form-control text-light" name="de_address" placeholder="Enter address" id="title">
              </div>
              <div class="form-group">
                 <label for="title">Descreption:</label>
                 <input type="text" class="form-control text-light" name="de_desc" placeholder="Enter Desc" id="title">
               </div>  
             
        
            
              


               <div class="form-group">
                 <label for="image">Image :</label>
                 <input type="file" class="form-control text-light" name="de_image" placeholder="Enter image" id="image">
               </div>
 
             
 
 
               <button type="submit" class="btn btn-primary">Add Dealer</button>
         </form>
         <br>
         <br>
 








        {{-- end     --}}

          </div>
    </div>
               
                

</div>
</div>
</div>
@include('admin.footer')