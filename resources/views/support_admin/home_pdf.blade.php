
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
<!-- partial -->
 <div class="main-panel">
          <div class="content-wrapper">
            

            
         <div class="row">
                <h1>Show Support</h1>
               
                <br>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        
                        <td>Email</td>
                        <td>Address</td>
                        <td>type</td>
                        <td>Phone</td>
                        <td>Image</td>
                        
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                        
                        <td>{{$item->email}}</td>
                        <td>{{$item->address}}</td>
                        <td>{{$item->user_type}}</td>
                        <td>{{$item->mobile}}</td>
                        <td><a href="users_images/{{$item->user_image}}"> <img src="users_images/{{$item->user_image}}" width="60px" height="60px" alt=""> </a>  </td>
                     
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
