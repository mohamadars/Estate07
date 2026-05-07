<html>
<head>




<meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
<style>
    body {
        font-family: amiri;
        font-size: 16pt;
        direction: rtl;
    }
</style>
</head>
<body style="dir:rtl">
  

<h1 style="text-align:center">عقد إيجار</h1>
       
<div class="row">
  <div class="col-6">
  <h2>الطرف الأول</h2>
            <table class="table ">
                                      <tr>
                                        <th>المكتب العقاري  </th>

                                        <th> {{$data->d_name}} </h2></td>
                                      </tr>
                                        <tr>
                                          <th>اسم المالك  </th>

                                          <th > {{$data->d_owner}} </h2></td>
                                       </tr>
                                        <tr>
                                         <th>الهاتف  </th>

                                          <th > {{$data->d_mobile}} </h2></td>
                                       </tr>
                                     
                                    </table>
  </div>
  <hr>
  <div class="col-6">
  <h1>الطرف الثاني</h1>
                       <table >
                                      <tr>
                                         <th>الاسم  </th>
                                        <th >{{$data->c_name}} </td>
                                        
                                      </tr>
                                        <tr>
                                          <th>العنوان  </th>
                                        <th >{{$data->c_address}} </td>
                                         
                                      </tr>
                                          <tr>
                                             <th>الهاتف  </th>
                                        <th >{{$data->c_mobile}} </td>
                                        
                                      </tr>
                                    </table>
  </div>
  <hr>
</div>
            
           

            
            
            
            

 
                  
        
                        
                                    <h2 > مواصفات العقار</h2>
                                    <table >
                                      <tr>
                                         <th>اسم العقار</th>
                                        <th>{{$data->es_title}} </td>
                                       
                                      </tr>
                                      <tr>
                                    <td>المواصفات</td>

                                        <td >{{$data->es_desc}} </td>
                                      </tr>
                                      <tr>
                                          <td>المنطقة</td>
                                        <td >{{$data->es_adress}} </td>
                                      
                                      </tr>
                                      <tr>
                                         <td>المساحة</td>
                                        <td >{{$data->es_area}} </td>
                                       
                                      </tr>
                                          <tr>
                                         <td>السعر</td>
                                        <td >{{$data->c_cost}} </td>
                                       
                                      </tr>
                                      
                                    </table>
                                    <hr>
                                    

                                  
                                     
                                 
                                      
                                            
        

                          
                  
                



        


  </body>
  </html>