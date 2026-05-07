
    @include('front.header')

         
<div class="container-fluid about py-5">
    <div class="container py-5">
        <div class="row g-5 align-items-top">
            <div class="col-lg-12 text-center">
        
            <x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight" style="font-family: arabic2;">
            {{ __('معلومات الزبائن') }}
        </h2>
    </x-slot>

    <div>
        <div class="max-w-7xl mx-auto py-10 sm:px-6 lg:px-8" style="font-family: arabic2;">
          
       <div class="row">
        <div class="mt-10 sm:mt-0  col-sm-12 text-center">
            <h2  style="font-family: arabic2;">{{ __('  صورة الزبون') }}</h2>  
            <br>
            <form action="{{ url('/edit_user_data') }}" method="post" enctype="multipart/form-data">
                        @csrf
            <img src="users_images/{{Auth::user()->user_image}}" alt="" style="width:300px;height:300px;display:block">
            <div class=" form-group" >
                            <label for="" style="font-family: arabic2;margin:5px" > صورة الإعلان : </label>
                          
                           
                             
                                
                         <input type="file"  id="" class="form-control" name="u_image">
                                
                            </div>
          
        </div>
                <div class="mt-10 sm:mt-0  col-sm-12">
            

                        <div class="row gy-2 gx-4 m-4">
                            <div class=" form-group" >
                                <label for="" style="font-family: arabic2;margin:5px" >  الاسم : </label>
                               <input type="hidden" name="u_id" value="{{Auth::user()->id}}">
                                <input type="text" class="form-control" name="u_name" value="{{Auth::user()->name}}">
                            </div>
        
                       
                            <div class=" form-group" >
                                <label for="" style="font-family: arabic2;margin:5px" >  البريد الالكتروني : </label>
                                <input type="email" class="form-control" name="u_email" value="{{Auth::user()->email}}">
                            </div>
                           
                            <div class=" form-group" >
                                <label for="" style="font-family: arabic2;margin:5px" >  العنوان  : </label>
                                <input type="text" class="form-control" name="u_address" value="{{Auth::user()->address}}">
                            </div>
                           
                     
                            <div class=" form-group" >
                                <label for="" style="font-family: arabic2;margin:5px" >  رقم الموبايل : </label>
                                <input type="text" class="form-control" name="u_mobile" value="{{Auth::user()->mobile}}">
                            </div>
                       
                        
                           
                       
                       
                           
                           
                           
                         
                         
                          
                            <input type="submit" value=" تحديث المعلومات"  class="btn btn-primary rounded-pill py-3 px-5 mt-2">
                      </form>

                </div>
          
                </div>
                
      
   
               

                
          

       
         
           

           

         
        </div>
    </div>
</x-app-layout>
         

</div></div></div></div>

   @include('front.footer')