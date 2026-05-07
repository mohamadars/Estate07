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
                                        <th style="dir:rtl;text-align:right"> {{$data->d_name}} </h2></td>
                                         <th>المكتب العقاري  </th>
                                      </tr>
                                        <tr>
                                          <th style="dir:rtl;text-align:right"> {{$data->d_owner}} </h2></td>
                                          <th>اسم المالك  </th>
                                       </tr>
                                        <tr>
                                          <th style="dir:rtl;text-align:right"> {{$data->d_mobile}} </h2></td>
                                          <th>الهاتف  </th>
                                       </tr>
                                     
                                    </table>
            </div>

              <div class="col-lg-6" style="dir:rtl;text-align:center">
            
              <h1>الطرف الثاني</h1>
                       <table class="table ">
                                      <tr>
                                        <th style="dir:rtl;text-align:right">{{$data->c_name}} </td>
                                         <th>الاسم  </th>
                                      </tr>
                                        <tr>
                                        <th style="dir:rtl;text-align:right">{{$data->c_address}} </td>
                                         <th>العنوان  </th>
                                      </tr>
                                          <tr>
                                        <th style="dir:rtl;text-align:right">{{$data->c_mobile}} </td>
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
                                        
                                        <th style="dir:rtl;text-align:right">{{$data->es_title}} </td>
                                        <th>اسم العقار</th>
                                      </tr>
                                      <tr>
                                      
                                        <td style="dir:rtl;text-align:right">{{$data->es_desc}} </td>
                                          <td>المواصفات</td>
                                      </tr>
                                      <tr>
                                       
                                        <td style="dir:rtl;text-align:right">{{$data->es_adress}} </td>
                                         <td>المنطقة</td>
                                      </tr>
                                      <tr>
                                        
                                        <td style="dir:rtl;text-align:right">{{$data->es_area}} </td>
                                        <td>المساحة</td>
                                      </tr>
                                         <tr>
                                        
                                        <td style="dir:rtl;text-align:right">{{$data->c_start}} </td>
                                        <td>تاريخ البدء</td>
                                      </tr>
                                         <tr>
                                        
                                        <td style="dir:rtl;text-align:right">{{$data->c_end}} </td>
                                        <td>تاريخ الانتهاء</td>
                                      </tr>
                                         <tr>
                                        
                                        <td style="dir:rtl;text-align:right">{{$data->c_cost}} </td>
                                        <td>السعر</td>
                                      </tr>
                                      
                                    </table>

                                  
                                     
                                  </div>
                
                           </div>
                            <div class="row gy-4">
                                  <div class="col-md-4">
                                  </div>
                                  <!-- customer order -->
                                  <div class="col-md-4">
 <!-- start -->
                                      
                                            
         <!-- end -->
                                  </div>
                            </div>

                          
                  
                



          </div>

  </div>
</div>
</section>
</main>
@include('front.footer')
