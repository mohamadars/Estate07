<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\estates;
use App\Models\dealer;
use App\Models\services;
use App\Models\orders;
use App\Models\of_orders;
use App\Models\complains;
use App\Models\oservices;
use App\Models\contract;
use App\Models\trans;
use Mpdf\Mpdf;
use Illuminate\Support\Facades\View;

class AdminController extends Controller
{
    //
    /* show_users */
    public function show_users(){  
        $data=user::All();     
        
        return view('admin.home',compact('data'));
    }
    /* delete_users */
    public function delete_user($id){  
        $data1=user::find($id); 
        $data1->delete();
        return redirect()->back()->with('message','user is deleted..');    
        
        
    }

        /* show_of_order */
           public function show_of_order(){  
            $of_data=of_orders::All();     
            
            return view('admin.show_of_order',compact('of_data'));
        }
             /* active office */
             public function active_office($id){

             $of_data=of_orders::All();  
            $data=of_orders::find($id);
      
            $data->o_status="active";
            $user_id=$data->user_id;
            $of_id=$data->od_id;
            $data_user=user::find($user_id);
            $data_user->admin_status="on";
            $data_user->user_type=$of_id;
            $data_user->admin_pass=$of_id;
            $data_user->save();

            $data->save();
            return view('admin.show_of_order',compact('of_data'));
            
            }

            /* pay office */
             public function pay_office($id){

             $of_data=of_orders::All();  
            $data=of_orders::find($id);
      
            $data->o_paid="yes";
            

            $data->save();
            return view('admin.show_of_order',compact('of_data'));
            
            }

    /* add estate */
    public function add_estate(){
        $dealer_data=dealer::all();
        return view('admin.add_estate',compact('dealer_data'));
    }

    /* show_estate */
    public function show_estate(){
        $data=estates::all();
        return view('admin.show_estate',compact('data'));
        }
/* add_services */
public function add_services(){
    $data=services::all();
    return view('admin.add_services',compact('data'));
}
/* show_services */
public function show_services(){
    $data=services::all();
    return view('admin.show_services',compact('data'));
    }
    /* delete_services */
    public function delete_services($id){
        $data1=services::find($id);
        $data1->delete();
        return redirect()->back()->with('message','services is deleted..');
        }
    /* delete_complain */
    public function delete_complain($id){
        $data1=complains::find($id);
        $data1->delete();
        return redirect()->back()->with('message','complain is deleted..');
        }
        /* delete_estate */
        
/* add_services_data */
public function add_services_data(Request $request){
    $se_data=new services();
    $se_data->se_title=$request->se_title;
   
    $se_data->se_price=$request->se_price;
    $se_data->se_desc=$request->se_desc;
    
    
         
  /* load image start */
  
  if($request->se_image!=null){
    
    $image1=$request->se_image;
    $image_name=time().'.'.$image1->getClientOriginalExtension();
    $request->se_image->move('service_image',$image_name);
    $se_data->se_image=$image_name;
    

    }
    $se_data->save();
              
return redirect()->back()->with('message','estate are Added..');

 }

 /* show_rent_orders */
 public function show_rent_orders(){
    $data=orders::where('action_type','=','إيجار')->get();
    $dealer_data=dealer::all();
    $user_data=user::all();
    $estate_data=estates::all();
    return view('admin.show_rent_order',compact('data','dealer_data','user_data','estate_data'));
    }

    /* show_contract */
    public function show_contract(){
        $data=orders::where('contract','=','yes')->get();
        $dealer_data=dealer::all();
        $user_data=user::all();
        $estate_data=estates::all();
        return view('admin.show_contract',compact('data','dealer_data','user_data','estate_data'));
        }

    /* show_sales_orders */
    public function show_sales_orders(){
        $data=orders::where('action_type','=','بيع')->get();
        $dealer_data=dealer::all();
        $user_data=user::all();
        $estate_data=estates::all();
        return view('admin.show_sales_order',compact('data','dealer_data','user_data','estate_data'));
        }

/* change_status */
public function change_status($id){
    $data=orders::find($id);
    $data->valuable="No";
    $data->accomplish="done";
    $data->save();
    return redirect()->back()->with('message','status changed');
    }
/* start_contract */
public function start_contract($id){
    $data=orders::find($id);
    $data->contract="yes";
    $data->accomplish="done";
    $data->save();
    return redirect()->back()->with('message','status changed');
    }
    /* end_contract */
    public function end_contract($id){
        $data=orders::find($id);
        $data->contract="no";
        $data->accomplish="no";
        $data->save();
        return redirect()->back()->with('message','status changed');
        }


    /* change_status_down */
    public function change_status_down($id){
        $data=orders::find($id);
        $data->valuable="yes";
        $data->accomplish="no";
        $data->save();
        return redirect()->back()->with('message','status changed');
        }

        /* delete_order */
        public function delete_order($id){
            $data=orders::find($id);
            $data->delete();
            
            return redirect()->back()->with('message','Order is deleted ');
            }

        /* show_Complain */
        public function show_Complain(){
          $data=complains::all();
          return view('admin.show_complain',compact('data'));
        }            

    /* show_rent */
    public function show_rent(){        
        
        $type="إيجار";
        $data=estates::where('es_action_type','=',$type)->get(); 
        return view('admin.show_rent',compact('data'));
    }

        /* show_rent */
        public function show_buy(){        
        
            $type="بيع";
            $data=estates::where('es_action_type','=',$type)->get(); 
            return view('admin.show_buy',compact('data'));
        }
        /* show_rent_contract */
        public function show_rent_contract(){
           $data=contract::where('c_type','=','إيجار')->get();
           return view('admin.show_contract_rent',compact('data'));


        }
              /* show_buy_contract */
        public function show_buy_contract(){
           $data=contract::where('c_type','=','بيع')->get();
           return view('admin.show_contract_buy',compact('data'));


        }
        /* delete_contract */
        public function delete_contract($id){
            $data=contract::find($id);
            $data->delete();
              return redirect()->back()->with('message','contract are deleted..');
        }
        /* show_contract_trans */
        public function show_contract_trans(){
            $data=trans::all();
            return view('admin.show_contract_trans',compact('data'));
            }

    /* add_etstate_data */

       public function add_estate_data(Request $request){
        $estate_data=new estates();
        $estate_data->es_title=$request->es_title;
        $estate_data->area_id=$request->es_area;
        $estate_data->es_price=$request->es_price;
        $estate_data->es_desc=$request->es_desc;
        $estate_data->es_address=$request->es_address;
        $estate_data->es_type=$request->es_type;
        $estate_data->es_action_type=$request->es_action;
        $estate_data->es_discount=$request->es_discount;
        $estate_data->de_id=$request->es_dealer;
        $estate_data->es_done="no";
      
             
      /* load image start */
      
      if($request->es_image!=null){
        
        $image1=$request->es_image;
        $image_name=time().'.'.$image1->getClientOriginalExtension();
        $request->es_image->move('es_images',$image_name);
        $estate_data->es_image=$image_name;
        

        }
        $estate_data->save();
                  
  return redirect()->back()->with('message','estate are Added..');
  
     }
   
        /* add_dealer */
        public function add_dealer(){
            return view('admin.add_dealer');
        }
        /* add_dealer_data */
        public function add_dealer_data(Request $request){
            $de_data=new dealer();
            $de_data->de_title=$request->de_title;
            $de_data->de_owner=$request->de_owner;
            $de_data->de_phone=$request->de_phone;
            $de_data->de_email=$request->de_email;
            $de_data->de_address=$request->de_address;
            $de_data->de_desc=$request->de_desc;
           
                 
          /* load image start */
          
          if($request->de_image!=null){
            
            $image1=$request->de_image;
            $image_name=time().'.'.$image1->getClientOriginalExtension();
            $request->de_image->move('de_images',$image_name);
            $de_data->de_image=$image_name;
            
    
            }
            $de_data->save();
                      
      return redirect()->back()->with('message','dealer are Added..');
      
         }

         /* show_dealer */
         public function show_dealer(){  
            $data=dealer::All();     
            
            return view('admin.show_dealer',compact('data'));
        }
        /* edit_dealer */
        public function edit_dealer($id){
            $data=dealer::find($id);
            return view('admin.edit_dealer',compact('data'));
            }
            /* update_dealer */
            public function edit_dealer_data(Request $request){
                $id=$request->de_id;
                $data=dealer::find($id);
                $data->de_title=$request->de_title;
                $data->de_owner=$request->de_owner;
                $data->de_phone=$request->de_phone;
                $data->de_email=$request->de_email;
                $data->de_address=$request->de_address;
                $data->de_desc=$request->de_desc;
                if($request->de_image2!=null){
                    $image1=$request->de_image2;
                    $image_name=time().'.'.$image1->getClientOriginalExtension();
                    $request->de_image2->move('de_images',$image_name);
                    $data->de_image=$image_name;
                }
                $data->save();
                return redirect()->back()->with('message','dealer are updated..');
                }
                         /* delete_dealer */
            public function delete_dealer($id){
                $data=dealer::find($id);
                $data->delete();
                return redirect()->back()->with('message','dealer are deleted..');
                }


                /******** office_admin************* */

     public function add_estate1(){
        $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->get();
        return view('office_admin.add_estate',compact('dealer_data'));
    }
   public function add_estate_data1(Request $request){
        $estate_data=new estates();
        $estate_data->es_title=$request->es_title;
        $estate_data->area_id=$request->es_area;
        $estate_data->es_price=$request->es_price;
        $estate_data->es_desc=$request->es_desc;
        $estate_data->es_address=$request->es_address;
        $estate_data->es_type=$request->es_type;
        $estate_data->es_action_type=$request->es_action;
        $estate_data->es_discount=$request->es_discount;
        $estate_data->de_id=$request->es_dealer;
        $estate_data->es_done="no";
      
             
      /* load image start */
      
      if($request->es_image!=null){
        
        $image1=$request->es_image;
        $image_name=time().'.'.$image1->getClientOriginalExtension();
        $request->es_image->move('es_images',$image_name);
        $estate_data->es_image=$image_name;
        

        }
        $estate_data->save();
                  
  return redirect()->back()->with('message','estate are Added..');
  
     }
   

    /* show_estate1 */
    public function show_estate1(){
         $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->first();
       
        $de_id=$dealer_data->id;
       
        $data=estates::where("de_id","=",$de_id)->get();
        return view('office_admin.show_estate',compact('data'));
        }

           /* show_rent1 */
    public function show_rent1(){        
        
        $type="إيجار";
         $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->first();
       
        $de_id=$dealer_data->id;
       
        $data=estates::where("de_id","=",$de_id)
                      ->where('es_action_type','=',$type)->get();
                        

        
        return view('office_admin.show_rent',compact('data'));
    }

         /* show_buy1 */
        public function show_buy1(){        
        
            $type="بيع";
             $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->first();
       
        $de_id=$dealer_data->id;
       
        $data=estates::where("de_id","=",$de_id)
                      ->where('es_action_type','=',$type)->get();

            return view('office_admin.show_buy',compact('data'));
        }

         /* show_rent_orders1 */
 public function show_rent_orders1(){

         $type="إيجار";
             $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->first();
       
        $de_id=$dealer_data->id;
       
        $data=orders::where("dealer_id","=",$de_id)
                      ->where('action_type','=',$type)->get();
    
    $dealer_data=dealer::all();
    $user_data=user::all();
    $estate_data=estates::all();
    return view('office_admin.show_rent_order',compact('data','dealer_data','user_data','estate_data'));
    }
   
public function show_sales_orders1(){
      $type="بيع";
             $user_id=(Auth::user()->id);
        $dealer_data=dealer::where("user_id","=",$user_id)->first();
       
        $de_id=$dealer_data->id;
       
        $data=orders::where("dealer_id","=",$de_id)
                      ->where('action_type','=',$type)->get();
        $dealer_data=dealer::all();
        $user_data=user::all();
        $estate_data=estates::all();
        return view('office_admin.show_sales_order',compact('data','dealer_data','user_data','estate_data'));
        }

        /* edit_dealer 1*/
        public function edit_dealer1($id){
            $data=dealer::find($id);
            return view('office_admin.edit_dealer1',compact('data'));
            }
            /* update_dealer */
            public function edit_dealer_data1(Request $request){
                $id=$request->de_id;
                $data=dealer::find($id);
                $data->de_title=$request->de_title;
                $data->de_owner=$request->de_owner;
                $data->de_phone=$request->de_phone;
                $data->de_email=$request->de_email;
                $data->de_address=$request->de_address;
                $data->de_desc=$request->de_desc;
                if($request->de_image2!=null){
                    $image1=$request->de_image2;
                    $image_name=time().'.'.$image1->getClientOriginalExtension();
                    $request->de_image2->move('de_images',$image_name);
                    $data->de_image=$image_name;
                }
                $data->save();
                return redirect()->back()->with('message','dealer are updated..');
                }
                         /* delete_dealer */
            public function delete_dealer1($id){
                $data=dealer::find($id);
                $data->delete();
                return redirect()->back()->with('message','dealer are deleted..');
                }


 /* support admin */
            /* show_users */
    public function show_users2(){  
        $data=user::All();     
        
        return view('support_admin.home',compact('data'));
    }
     /* show_dealer2 */
         public function show_dealer2(){  
            $data=dealer::All();     
            
            return view('support_admin.show_dealer',compact('data'));
        }
         /* show_estate2 */
    public function show_estate2(){
        $data=estates::all();
        return view('support_admin.show_estate',compact('data'));
        }

    /* show_rent */
        public function show_rent2(){        
        
        $type="إيجار";
        $data=estates::where('es_action_type','=',$type)->get(); 
        return view('support_admin.show_rent',compact('data'));
    }

        /* show_buy2 */
        public function show_buy2(){        
        
            $type="بيع";
            $data=estates::where('es_action_type','=',$type)->get(); 
            return view('support_admin.show_buy',compact('data'));
        }

          /* show_Complain2 */
        public function show_Complain2(){
          $data=complains::all();
          return view('support_admin.show_complain',compact('data'));
        }            
/* accomplish */
    public function accomplish(){
          $data=complains::all();
          return view('support_admin.show_complain1',compact('data'));
        }  

        /* show_all_estate */
            public function show_all_estate(){
        $data=estates::all();
        return view('support_admin.show_estate1',compact('data'));
        }
        /* show_services_order */
        
            public function show_services_order(){
        $data=oservices::all();
        return view('support_admin.show_service_order',compact('data'));
        }
/* change_service_order */
public function change_service_order($id){
    $data=oservices::find($id);
    $data->os_status="تم التفعيل";

    $data->save();
    return redirect()->back()->with('message','status changed');
    }
    /* delete_service_order */
public function delete_service_order($id){
    $data=oservices::find($id);
    $data->delete();

  
    return redirect()->back()->with('message','Order delete');
    }

    
        /* change_complain */
           public function change_complain($id){
        
          $data1=complains::where('id','=',$id)->first();
          
          $data1->status="Done";
          $data1->save();
        
           $data=complains::all();

          return view('support_admin.show_complain1',compact('data'));
        }  

        /* show_rent_contract */
              public function show_rent_contract1(){
           $data=contract::where('c_type','=','إيجار')->get();
           return view('support_admin.show_rent_contract',compact('data'));


        }
             /* show_sales_contract */
              public function show_sales_contract1(){
           $data=contract::where('c_type','=','بيع')->get();
           return view('support_admin.show_sales_contract',compact('data'));


        }
        /* printering pdf */
  public function view_user_pdf(){
        $data=user::all();
    
     $html = View::make('support_admin.home_pdf',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }

        /* view_dealer_pdf */

         public function view_dealer_pdf(){
        $data=dealer::all();
    
     $html = View::make('support_admin.print_dealer',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }

        /* print estate */
         /* view_dealer_pdf */

         public function view_estate_pdf(){
        $data=estates::all();
    
     $html = View::make('support_admin.print_estate',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }

        /* print rent */
          public function view_rent_pdf(){
        
       $data=contract::where('c_type','=','إيجار')->get();

    
     $html = View::make('support_admin.print_rent1',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }
   

        /* view_sales_pdf */
        /* print rent */
          public function view_sales_pdf(){
        
       $data=contract::where('c_type','=','بيع')->get();

    
     $html = View::make('support_admin.print_sale1',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }

        /* view_complain_pdf */

 /* print rent */
          public function view_complain_pdf(){
        
       $data=complains::all();

    
     $html = View::make('support_admin.print_complains',compact('data'))->render();
                   
                 

 $mpdf = new \Mpdf\Mpdf([
    'fontDir' => array_merge((new \Mpdf\Config\ConfigVariables())->getDefaults()['fontDir'], [
        resource_path('fonts'),
    ]),
    'fontdata' => (new \Mpdf\Config\FontVariables())->getDefaults()['fontdata'] + [
        'amiri' => [
            'R' => 'Amiri-Regular.ttf',
        ],
    ],
    'mode' => 'utf-8',
    'format' => 'A4',
    'default_font' => 'amiri', // أو الخط الذي تختاره
    'default_font_size' => 16,
    'directionality' => 'rtl',
    'autoScriptToLang' => true,
    'autoLangToFont' => true,
    'default_direction' => 'rtl', // هنا تغيّر الخط الافتراضي
    ]);
        // Write HTML to PDF
        $mpdf->WriteHTML($html);
        
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }


}