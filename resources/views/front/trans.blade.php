
<base href="/public">
@include('front.header')

<main class="main">
<br>

<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row py-5 ">
             <div class="col-6 ">
                <img src="pay_images/pay.jpg" alt="">
             </div>
            <div class="col-lg-6 py-5">
<!-- start -->
 <h1>Add BANK Payment </h1>
         
           <form action="{{ url('/add_trans_data') }}" method="post" enctype="multipart/form-data">
             @csrf
<br>
       <div class="form-group">
                <label for="title">Bank Or Money Agency:</label>
                <input type="hidden" name="c_id" value="{{$data->id}}">
                <input type="text" class="form-control  py-1" name="c_office" placeholder="Enter title" id="title">

               
              </div>
              <br>
               <div class="form-group">
                 <label for="title">Payment Amount:</label>
                 <input type="text" class="form-control  py-1" name="c_amount" placeholder="Enter amount" value="{{$data->c_cost}}" id="title">
               </div>
 <br>
              
               <div class="form-group">
                 <label for="image"> Transaction Image :</label>
                 <input type="file" class="form-control  py-1" name="c_image" placeholder="Enter image" id="image">
               </div>
 
             
 
 <br>
               <button type="submit" class="btn btn-primary">Add Payment</button>
         </form>
         <br>
<!-- end -->

</div></div></div></div>



</main>
@include('front.footer')

