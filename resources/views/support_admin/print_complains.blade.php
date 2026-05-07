
 <!-- partial -->
 <div class="main-panel">
          <div class="content-wrapper">
            


         <br>
         <div class="row">
                <h1> Show Complains</h1>
                <br>
                <br>
                <table class='table'>
                    <tr>
                        <td>Name</td>
                        <td>Email</td>
                        <td>Subject</td>
                        <td>Message</td>
                      
                     
                    </tr>

                  @foreach($data as $item)

                  <tr>
                        <td>{{$item->name}}</td>
                       
                        <td>{{$item->email}}</td>
                       
                        <td>{{$item->subject}}</td>
                        <td>{{$item->complain}}</td>
                    </tr>

                  @endforeach

                  
                </table>

</div>
</div>
</div>
