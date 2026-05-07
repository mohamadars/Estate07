<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Exception;
use App\Models\User;
use App\Models\dealer;
use App\Models\estates;
use App\Models\services;
use App\Models\orders;
use App\Models\complains;
use App\Models\contract;
use App\Models\trans;
use App\Models\oservices;
use App\Models\of_orders;
use Carbon\Carbon;
/* use Barryvdh\DomPDF\Facade\Pdf;  */
use Mpdf\Mpdf;

class HomeController extends Controller
{


     /* index */

     public function home(){
        return view('front.home');
    }
    
       /* change_pass */ 
       public function change_pass(){
        return view('front.change_pass');

       }
       /* user_profile */
       public function user_profile(){
        return view('front.user_profile');

       }

    /* about */
    public function about(){        
        
            return view('front.about');
        }
/* /services */
public function services(){  
    $data=services::all();      
        
    return view('front.services',compact('data'));
}
/* del_contract */
public function del_contract($id){
    $data=contract::find($id);
    $data->delete();

}
/* del_oservices */
public function del_oservices($id){
    $data=oservices::find($id);
    $data->delete();
    return redirect()->back();


    }

 /* delete_order */
 public function delete_user_order($id){
    $data=orders::find($id);
    $data->delete();
   
            $user_id=Auth::user()->id;
           $user_order=orders::where('user_id','=',$user_id)->get();
            $estate_data=estates::all();
            $dealer_data=dealer::all();
            return view('front.customer',compact('user_order','estate_data','dealer_data'));
    }

    /* make_contract */

        public function make_contract($id){
        $data=orders::find($id);
        /* $data->contract="yes";
        $data->save(); */
       $es_id=$data->estate_id;
       $d_id=$data->dealer_id;

                $user_id=Auth::user()->id;
             $user_data=user::find($user_id);
                $estate_data=estates::find($es_id);
                $dealer_data=dealer::find($d_id);
                return view('front.contract',compact('data','estate_data','dealer_data','user_data','user_id','es_id','d_id'));
        }
        /* view_contract */
        public function view_contract_pdf($id){
         $c_id=$id;
          $data=contract::find($c_id);
           $type=$data->c_type;
          /*  dd($type); */
             
                    if($type=="إيجار"){

                    $html = View::make('front.contract_pdf1',compact('data'))->render();
                    }
                    else
                    {
                   $html = View::make('front.contract_pdf1_buy',compact('data'))->render();
                    }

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

        // Output to browser
        return response($mpdf->Output('', 'S'), 200)
               ->header('Content-Type', 'application/pdf');

        }
/* add_trans_data */
public function add_trans_data(Request $request){
    $u_id=Auth::user()->id;
    $c_id=$request->c_id;

    $data=new trans();
    $data->contract_id=$c_id;
    $data->user_id=$u_id;
    $data->office=$request->c_office;
     $data->amount=$request->c_amount;
       if($request->c_image!=null){
            
            $image1=$request->c_image;
            $image_name=time().'.'.$image1->getClientOriginalExtension();
            $request->c_image->move('pay_images',$image_name);
            $data->image=$image_name;
            
            }

         $data->save();
         $c_data=contract::find($c_id);
         $c_data->pay_type="trans";

         $c_data->trans_id=$data->id;
         $c_data->active="مفعل";
         $c_data->save();
         return redirect()->back();


}
        /* add_contract_data */
         public function add_contract_data(Request $request){
                $data=new contract();
                
                $data->user_id=$request->user_id;
                
                $data->d_id=$request->d_id;
                $data->es_id=$request->es_id;
                $data->c_name=$request->c_name;
                $data->c_address=$request->c_address;
                $data->c_mobile=$request->c_mobile;
                $data->d_name=$request->d_name;
                $data->d_owner=$request->d_owner;
                $data->d_mobile=$request->d_mobile;
                $data->es_title=$request->es_title;
                $data->es_desc=$request->es_desc;
                $data->es_area=$request->es_area;
                $data->es_address=$request->es_address;
                $data->c_start=$request->c_start;
                $data->c_end=$request->c_end;
                $data->c_cost=$request->c_cost;
                $data->c_type=$request->c_type;



                $data->save();
                return redirect()->back();
            }




        /* show_customer */
        public function show_customer1(){
                    $user_id=Auth::user()->id;
                    $user_order=orders::where('user_id','=',$user_id)->get();
                    $estate_data=estates::all();
                    $dealer_data=dealer::all();
                    return view('front.customer',compact('user_order','estate_data','dealer_data'));
            }

            /* show_customer_contract */
            public function show_customer_contract(){
                $user_id=Auth::user()->id;
                    $contract=contract::where('user_id','=',$user_id)->get();
                   
                    return view('front.customer_contract',compact('contract'));
            }

            /* view_contract */
            public function view_contract($id){
              
                $data=contract::find($id);
                $type=$data->c_type;
             
                    if($type=="إيجار"){
                    return view('front.contract_pdf',compact('data'));
                   }
                    else
                    {
                    return view('front.contract_pdf_buy',compact('data'));
                    }
        
                }



            /* edit_user data */
            /* edit_user_data */
        public function edit_user_data(Request $request){
         $data=user::find($request->u_id);
         $data->name=$request->u_name;
         $data->email=$request->u_email;
         $data->mobile=$request->u_mobile;
         $data->address=$request->u_address;
         if($request->u_image!=null){
            
            $image1=$request->u_image;
            $image_name=time().'.'.$image1->getClientOriginalExtension();
            $request->u_image->move('users_images',$image_name);
            $data->user_image=$image_name;
            
            }

         $data->save();
         return redirect()->back();


        }

            /* add_compain */
            public function add_complain(Request $request){
                $data=new complains();
                
                $data->email=$request->email;
                $data->name=$request->name;
                $data->subject=$request->subject;
                $data->complain=$request->message;
                $data->save();
                return redirect()->back();
            }


/* /rent */
public function rent(){        
        
    $type="إيجار";
    $data=estates::where('es_action_type','=',$type)->get(); 
    return view('front.show_rent_estate',compact('data'));
}

/* /buy */
public function buy(){        
    $type="بيع";
    $data=estates::where('es_action_type','=',$type)->get(); 
    return view('front.show_buy_estate',compact('data'));
}
/* /offices */
public function offices(){   
    $data=dealer::all();     
        
    return view('front.estate_office',compact('data'));
}
/* show_de_estate */
public function show_de_estate($id){
    $data_de=dealer::find($id);
    $data=estates::where('de_id','=',$id)->get();    
    return view('front.show_de_estate',compact('data','data_de'));
    }
/* es_detailes */
public function es_detailes($id){
    $item=estates::find($id);
    $dealer_id=$item->de_id;
    $data=dealer::find($dealer_id);  
    return view('front.es_detailes',compact('item','data'));
    }
    /* add_uservice */
    public function add_uservice($id){
   if(Auth::check()){
            $user_id=Auth::user()->id;
            $s_data=services::find($id);
            
            $os_data= new oservices;
            $os_data->os_id=$s_data->id;
            $os_data->user_id=$user_id;
            $os_data->os_title=$s_data->se_title;
            $os_data->os_desc=$s_data->se_desc;
            $os_data->os_price=$s_data->se_price;
            $os_data->os_status="غير مفعل";
            $os_data->save();
             return redirect()->back();

   }
   
   else
   {
      return redirect('login');
   }
    }
    /* show_customer_services */
        public function show_customer_services(){
                $user_id=Auth::user()->id;
                    $os_data=oservices::where('user_id','=',$user_id)->get();
                   
                    return view('front.show_customer_services',compact('os_data'));
            }

    /* add_order */
    public function add_order($id){
        if(Auth::check()){
            $user_id=Auth::user()->id;
         
            $es_data=estates::find($id);
            $dealer_id=$es_data->de_id;
            $data=new orders;
            $data->user_id=$user_id;
            $data->estate_id=$id;
            $data->dealer_id=$dealer_id;
            $data->accomplish="no";
            $data->action_type=$es_data->es_action_type;
            $data->valuable="yes";
            $data->save();
            $user_order=orders::where('user_id','=',$user_id)->get();
            $estate_data=estates::all();
            $dealer_data=dealer::all();
            return view('front.customer',compact('user_order','estate_data','dealer_data'));
          
        }
        else{
            return redirect('login');
        }
     
        }


/* /callus */
public function callus(){        
        
    return view('front.callus');
}
/* complain */
public function complain(){        
        
    return view('front.complain');
}
/* search */
public function search(){   
        
        
    return view('front.show_search');
}
/* do_search */
public function do_search(Request $request){   
    $type=$request->type;
    $action=$request->action;   
    $postdata="yes";  
        $data=estates::where('es_type','=',$type)->where('es_action_type','=',$action)->get();
        return view('front.show_search',compact('data','postdata','type','action'));
}
    //
    public function logout(){
        Auth::logout();
        return view('front.home');
    }

    public function redirect1(){
     $usertype=Auth::user()->user_type;
     /* dd($usertype); */
     if($usertype==0){
        return view('front.home');
     }
     else
     {
        $data=user::All();     
        
        return view('admin.home',compact('data'));
        /* return  view('admin.home'); */

     }

    }

    /* strip function */

public function stripe($total)
{
    return view('front.stripe',compact('total'));
}
/* pay_trans */
public function pay_trans($id)

{
    $data=contract::find($id);
    return view('front.trans',compact('data'));
}
/* make_of_pay */
/* public function make_of_pay($id)

{
    $data=contract::find($id);
    return view('front.trans',compact('data'));
} */

public function stripePost(Request $request,$total)
{
    Stripe\Stripe::setApiKey(env('STRIPE_SECRET'));

    Stripe\Charge::create ([
            "amount" => $total * 100,
            "currency" => "sp",
            "source" => $request->stripeToken,
            "description" => "Test payment from itsolutionstuff.com." 
    ]);
  
    Session::flash('success', 'Payment successful!');
          
    return back();
}

/* office admin */
 public function addoffice($id){
            if(Auth::check()){
              $regtype=$id;
            return view('front.addoffice',compact('regtype'));
            }
            else
            {
                return redirect('login'); 
            }
        }

        /* add_office_data */
        public function add_office_data(Request $request){
          
           
            $user_id=Auth::user()->id;
            $de_data=new dealer();
         
            $user_id=$user_id;
            $de_data->de_title=$request->de_title;
            $de_data->de_owner=$request->de_owner;
            $de_data->de_phone=$request->de_phone;
            $de_data->de_email=$request->de_email;
            $de_data->de_address=$request->de_address;
            $de_data->de_desc=$request->de_desc;
            $de_data->user_id=$user_id;
                 
          /* load image start */
          
          if($request->de_image!=null){
            
            $image1=$request->de_image;
            $image_name=time().'.'.$image1->getClientOriginalExtension();
            $request->de_image->move('de_images',$image_name);
            $de_data->de_image=$image_name;
            
    
            }
            $de_data->save();
            $of_id=$de_data->id;
           

            $o_order=new of_orders();
            $o_order->od_id=$of_id;
            $o_order->user_id=$user_id;
            $o_order->o_regtype=$request->o_regtype;
            $o_order->o_name=$request->de_owner;
            $o_order->o_start=$request->start_date;
                          
       /* add month */
            $mo=(int)($request->o_regtype);
         
            $end=$request->start_date;
            $newDate = Carbon::parse($end)->addMonths($mo); 
            $o_order->o_end= $newDate->format('Y-m-d');
            $o_order->o_status="disable";
            $o_order->o_paid="no";
            $o_order->save();
            
            $of_data=of_orders::where('od_id','=',$of_id)->get();
            
             return redirect()->back();

            /* return redirect('of_dashboard')->with(compact('of_data','of_id')); */

            
/*             return view('front.office_dash',compact('of_data','of_id'));
 */      
         }

          public function show_customer(){

                   if (Auth::user()->admin_status=="on"){
                     
                     $user_id=Auth::user()->id;
                     $of_data=of_orders::where('user_id','=',$user_id)->get();
                      $user_order=orders::where('user_id','=',$user_id)->get();
                    $estate_data=estates::all();
                    $dealer_data=dealer::all();
                    return view('front.office_dash',compact('user_order','estate_data','dealer_data','of_data'));
                   }
                    else{
                    $user_id=Auth::user()->id;
                    $user_order=orders::where('user_id','=',$user_id)->get();
                    $estate_data=estates::all();
                    $dealer_data=dealer::all();
                    $of_data=of_orders::where('user_id','=',$user_id)->get();
                    return view('front.customer',compact('user_order','estate_data','dealer_data','of_data'));
                    }
                    
                    
            }
            /* admin_login */
            public function admin_login(){
                  $user_id=Auth::user()->id;
                  
                 
                  $data1=dealer::where('user_id','=',$user_id)->get();
/*              dd($data1);
 */                   $data=user::All();     
        
              return view('office_admin.home',compact('data1','user_id'));
                   }

public function googlepage(){
    return socialite::driver('google')->redirect();
}
/* google callback */
public function googlecallback(){
            try {
      
            $user = Socialite::driver('google')->user();
       
            $finduser = User::where('google_id', $user->id)->first();
       
            if($finduser)

            {
       
                Auth::login($finduser);
      
                return redirect()->intended('dashboard');
       
            }

            else

            {
                $newUser = User::create([
                    'name' => $user->name,
                    'email' => $user->email,
                    'google_id'=> $user->id,
                    'password' => encrypt('123456dummy')
                ]);
      
                Auth::login($newUser);
      
                return redirect()->intended('dashboard');
            }
      
        } catch (Exception $e) {
            dd($e->getMessage());
        }


}

public function redirect(){
     $usertype=Auth::user()->user_type;
     /* dd($usertype); */
       if($usertype>2){
       $user_id=Auth::user()->id;
                  
                 
                  $data1=dealer::where('user_id','=',$user_id)->get();
/*              dd($data1);
 */                   $data=user::All();     
        
              return view('office_admin.home',compact('data1','user_id'));
     }
    elseif($usertype==2){
        $data=user::All();  
        return view('support_admin.home',compact('data'));
     }
     elseif($usertype==1)
     {
        $data=user::All();     
        
        return view('admin.home',compact('data'));
        /* return  view('admin.home'); */

     }
     else
     {
        return view('front.home');
     }
     
    

    }

    /* end ======= */

    /* regoffice */
 public function regoffice(){         
        
            return view('front.regoffice');
        }

}
