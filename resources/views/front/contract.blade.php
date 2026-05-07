<base href="/public">
@include('front.header')
<style>
    @font-face {
    font-family: 'arabic1';
    src:url('')
    src:  url('front/fonts/Almarai-Bold.ttf');
          
  }

  @font-face {
    font-family: 'arabic2';
    src:  url('front/fonts/Almarai-ExtraBold.ttf');
          
  }
  h1,h2{
    font-family: arabic2;
    
  }
    body,th,td{
    font-family: arabic2;
    font-size:18px;
    
  }
  lable{
    dir:rtl;
    text-align:right;
    
  }
</style>
<main class="main">

 <!-- Page Title -->
 <div class="page-title" data-aos="fade">
      <div class="heading">
        <div class="container">
           <h1 style="dir:rtl;text-align:center"> عقد إيجار </h1>
          <div class="row d-flex justify-content-center text-center">
            
            <div class="col-lg-6" style="dir:rtl;text-align:center">
             
              <h1>الطرف الأول</h1>
            <table class="table ">
                                      <tr>
                                        <th style="dir:rtl;text-align:right"> {{$dealer_data->de_title}} </h2></td>
                                         <th>المكتب العقاري  </th>
                                      </tr>
                                        <tr>
                                          <th style="dir:rtl;text-align:right"> {{$dealer_data->de_owner}} </h2></td>
                                          <th>اسم المالك  </th>
                                       </tr>
                                        <tr>
                                          <th style="dir:rtl;text-align:right"> {{$dealer_data->de_phone}} </h2></td>
                                          <th>الهاتف  </th>
                                       </tr>
                                     
                                    </table>
            </div>

              <div class="col-lg-6" style="dir:rtl;text-align:center">
            
              <h1>الطرف الثاني</h1>
                       <table class="table ">
                                      <tr>
                                        <th style="dir:rtl;text-align:right">{{$user_data->name}} </td>
                                         <th>الاسم  </th>
                                      </tr>
                                        <tr>
                                        <th style="dir:rtl;text-align:right">{{$user_data->address}} </td>
                                         <th>العنوان  </th>
                                      </tr>
                                          <tr>
                                        <th style="dir:rtl;text-align:right">{{$user_data->mobile}} </td>
                                         <th>الهاتف  </th>
                                      </tr>
                                    </table>
            
            </div>
          </div>
        </div>
      </div>
      
    </div><!-- End Page Title -->
 <!-- Real Estate Section -->
  <div class="container" style="dir:rtl;text-align:right;font-size:25px;margin-left:150px;padding 20px;"><p>قد اتفق الطرفان على استئجار العقار ذو المواصفات المذكور بالاسفل  لمدة سنة ضمن احكام الايجار في الجمهورية العربية السورية وضمن احكام التأمين تم توفيق العقد </p>
</div>
 <section id="real-estate" class="real-estate section">


  <div class="row gy-4">
    
          <div class="col-lg-12">
                  
        
                          <div class="row gy-4">
                                  <!-- customer info -->
                                  <div class="col-md-3">
                                  </div>
                                  <!-- customer order -->
                                  <div class="col-md-6">
                                    <h2 style="dir:rtl;text-align:right">: مواصفات العقار</h2>
                                    <table class="table ">
                                      <tr>
                                        
                                        <th style="dir:rtl;text-align:right">{{$estate_data->es_title}} </td>
                                        <th>اسم العقار</th>
                                      </tr>
                                      <tr>
                                      
                                        <td style="dir:rtl;text-align:right">{{$estate_data->es_desc}} </td>
                                          <td>المواصفات</td>
                                      </tr>
                                      <tr>
                                       
                                        <td style="dir:rtl;text-align:right">{{$estate_data->es_adress}} </td>
                                         <td>المنطقة</td>
                                      </tr>
                                      <tr>
                                        
                                        <td style="dir:rtl;text-align:right">{{$estate_data->area_id}} </td>
                                        <td>المساحة</td>
                                      </tr>
                                      <tr>
                                      
                                    </table>

                                  
                                     
                                  </div>
                
                           </div>
                            <div class="row gy-4">
                                  <div class="col-md-4">
                                  </div>
                                  <!-- customer order -->
                                  <div class="col-md-4">
 <!-- start -->
                                       <form style="dir:rtl;text-align:right;" action="{{ url('/add_contract_data') }}" method="post" enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{$user_id}}">
                                            <input type="hidden" name="d_id" value="{{$d_id}}">
                                            <input type="hidden" name="es_id" value="{{$es_id}}">
                                            <input type="hidden" name="c_name" value="{{$user_data->name}}">
                                            <input type="hidden" name="c_address" value="{{$user_data->address}}">
                                            <input type="hidden" name="c_mobile" value="{{$user_data->mobile}}">
                                            <input type="hidden" name="d_name" value="{{$dealer_data->de_title}}">
                                            <input type="hidden" name="d_owner" value="{{$dealer_data->de_owner}}">
                                            <input type="hidden" name="d_mobile" value="{{$dealer_data->de_phone}}">
                                            <input type="hidden" name="es_title" value="{{$estate_data->es_title}}">
                                            <input type="hidden" name="es_desc" value="{{$estate_data->es_desc}}">
                                            <input type="hidden" name="es_area" value="{{$estate_data->area_id}}">
                                            <input type="hidden" name="es_address" value="{{$estate_data->es_address}}">

                                             <input type="hidden" name="c_type" value="{{$data->action_type}}">
                                              <div class="form-group">
                                                <label for="title">تاريخ البدء </label>
                                                <input type="Date" class="form-control " name="c_start" placeholder="Enter title" id="title">
                                              </div>
                                              <div class="form-group">
                                                <label for="title">تاريخ الانتهاء </label>
                                                <input type="Date" class="form-control " name="c_end" placeholder="Enter Owner" id="title">
                                              </div>
                                              <div class="form-group">
                                                <label for="title">المبلغ المطلوب  </label>
                                                <input type="text" class="form-control " name="c_cost"  id="title">
                                              </div> 
                                              <br>      
                                              <button type="submit" class="btn btn-success">إنشاء عقد</button>
                                          </form>
         <!-- end -->
                                  </div>
                            </div>

                          
                  
                



          </div>

  </div>
</div>
</section>
</main>
@include('front.footer')
