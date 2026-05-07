@include('admin.header')

@include('admin.sidebar1')
 <!-- partial -->
 <div class="main-panel">
          <div class="content-wrapper">
            <div class="row">
                <h1>Add Services</h1>
               
                <form action="{{ url('/add_services_data') }}" method="post" enctype="multipart/form-data">
             @csrf
               <div class="form-group">
                 <label for="title">Title:</label>
                 <input type="text" class="form-control text-light" name="se_title" placeholder="Enter title" id="title">
               </div>
              
            
              <div class="form-group">
                 <label for="title">Descreption:</label>
                 <input type="text" class="form-control text-light" name="se_desc" placeholder="Enter Desc" id="title">
               </div>  
              
            
               <div class="form-group">
                 <label for="image">Image :</label>
                 <input type="file" class="form-control text-light" name="se_image" placeholder="Enter image" id="image">
               </div>
               <div class="form-group">
                 <label for="title">Price:</label>
                 <input type="text" class="form-control text-light" name="se_price" placeholder="Enter price" id="title">
               </div> 
 
             
 
 
               <button type="submit" class="btn btn-primary">Add Service</button>
         </form>
         <br>
         <br>

</div>
</div>
</div>
@include('admin.footer')