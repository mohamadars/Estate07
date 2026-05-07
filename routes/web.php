<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;

/* Route::get('/', function () {
    return view('welcome');


}); */
/* index */
Route::get('/', [HomeController::class, 'home']);

/* /about */
Route::get('/about', [HomeController::class, 'about']);

/* services */
Route::get('/services', [HomeController::class, 'services']);

/* rent */
Route::get('/rent', [HomeController::class, 'rent']);
/* estate office */
Route::get('/offices', [HomeController::class, 'offices']);
/* show_de_estate */
Route::get('/show_de_estate/{id}', [HomeController::class, 'show_de_estate']);
/* show_of_order */
Route::get('/show_of_order',[AdminController::class,'show_of_order']);
/* active_office */
Route::get('/active_office/{id}',[AdminController::class,'active_office']);
/* pay_office */
Route::get('/pay_office/{id}',[AdminController::class,'pay_office']);


/* buy */
Route::get('/buy', [HomeController::class, 'buy']);
/* callus */
Route::get('/callus', [HomeController::class, 'callus']);
/* es_detailes */
Route::get('/es_detailes/{id}', [HomeController::class, 'es_detailes']);
/* Add_order */
Route::get('/add_order/{id}', [HomeController::class, 'add_order']);
/* complain */
Route::get('/complain', [HomeController::class, 'complain']);

/* search */
Route::get('/search', [HomeController::class, 'search']);
/* do_search */
Route::post('/do_search', [HomeController::class, 'do_search']);

Route::get('/delete_user_order/{id}',[HomeController::class,'delete_user_order']);

/* make_contract */
Route::get('/make_contract/{id}',[HomeController::class,'make_contract']);
/* view_contract */
Route::get('/view_contract_pdf/{id}',[HomeController::class,'view_contract_pdf']);
/* show_customer */
Route::get('/show_customer', [HomeController::class, 'show_customer']);
/* show_customer_contract */
Route::get('/show_customer_contract', [HomeController::class, 'show_customer_contract']);
/* show_customer_services */
Route::get('/show_customer_services', [HomeController::class, 'show_customer_services']);
/* del_oservices */
Route::get('/del_oservices/{id}', [HomeController::class, 'del_oservices']);
/* view_contract */
Route::get('/view_contract/{id}', [HomeController::class, 'view_contract']);
/* pay_trans */
Route::get('/pay_trans/{id}', [HomeController::class, 'pay_trans']);
/* make_of_pay */
Route::get('/make_of_pay/{id}', [HomeController::class, 'make_of_pay']);

/* add_uservice */
Route::get('/add_uservice/{id}', [HomeController::class, 'add_uservice']);
/* add_trans_data */
Route::post('/add_trans_data', [HomeController::class, 'add_trans_data']);
/* del_contract */
Route::get('/del_contract/{id}', [HomeController::class, 'del_contract']);
/* add_compain */
Route::post('/add_complain', [HomeController::class, 'add_complain']);
/* add_contract_data */
Route::post('/add_contract_data', [HomeController::class, 'add_contract_data']);
/* user_profile */
Route::get('/user_profile', [HomeController::class, 'user_profile']);
/* change_pass */
Route::get('/change_pass', [HomeController::class, 'change_pass']);
Route::post('/edit_user_data', [HomeController::class, 'edit_user_data']);
/* pay */
/* Route::get('/pay_stripe/{total}',[HomeController::class,'stripe']); */
Route::get('stripe/{total}',[HomeController::class, 'stripe']);

Route::post('stripe/{total}',[HomeController::class, 'stripePost'])->name('stripe.post');

/* regoffice */
Route::get('/regoffice', [HomeController::class, 'regoffice']);
/* addoffice */
Route::get('/addoffice/{id}', [HomeController::class, 'addoffice']);
Route::post('/add_office_data',[HomeController::class,'add_office_data']);

/* google Auth */
Route::get('auth/google', [HomeController::class, 'googlepage']);
Route::get('auth/google/callback', [HomeController::class, 'googlecallback']);

Route::get('/admin_login', [HomeController::class, 'admin_login']);



/* office controller */
Route::get('/add_estate1',[AdminController::class,'add_estate1']);
Route::get('/show_estate1', [AdminController::class, 'show_estate1']);
Route::post('/add_estate_data1',[AdminController::class,'add_estate_data1']);
/* show_rent1 */
Route::get('/show_rent1', [AdminController::class, 'show_rent1']);
/* show_buy1 */
Route::get('/show_buy1', [AdminController::class, 'show_buy1']);
/* show_rent_orders1 */
Route::get('/show_rent_orders1', [AdminController::class, 'show_rent_orders1']);
/* show_sales_orders1 */
Route::get('/show_sales_orders1', [AdminController::class, 'show_sales_orders1']);
/* accomplish */

Route::get('/accomplish', [AdminController::class, 'accomplish']);
/* change_complain */
Route::get('/change_complain/{id}',[AdminController::class,'change_complain']);
/* show_all_estate */
Route::get('/show_all_estate', [AdminController::class, 'show_all_estate']);
/* show_rent_contract */
Route::get('/show_rent_contract1', [AdminController::class, 'show_rent_contract1']);
/* show_sales_contract */
Route::get('/show_sales_contract1', [AdminController::class, 'show_sales_contract1']);
/* show_services_order */
Route::get('/show_services_order', [AdminController::class, 'show_services_order']);
/* delete_service_order */
Route::get('/delete_service_order/{id}',[AdminController::class,'delete_service_order']);

/* change_service_order */
Route::get('/change_service_order/{id}',[AdminController::class,'change_service_order']);

/* support controller */

/* show_users2 */
Route::get('/show_users2', [AdminController::class, 'show_users2']);
/* print users  view_user_pdf*/
Route::get('/view_user_pdf', [AdminController::class, 'view_user_pdf']);
/* view_dealer_pdf */
Route::get('/view_dealer_pdf', [AdminController::class, 'view_dealer_pdf']);
/* view_estate_pdf */
Route::get('/view_estate_pdf', [AdminController::class, 'view_estate_pdf']);
/* view_rent_pdf */
Route::get('/view_rent_pdf', [AdminController::class, 'view_rent_pdf']);
/* view_sales_pdf */
Route::get('/view_sales_pdf', [AdminController::class, 'view_sales_pdf']);
/* view_complain_pdf */
Route::get('/view_complain_pdf', [AdminController::class, 'view_complain_pdf']);



/* show_dealer2 */
Route::get('/show_dealer2',[AdminController::class,'show_dealer2']);
/* show estate2 */
Route::get('/show_estate2', [AdminController::class, 'show_estate2']);
/* show_rent2 */
Route::get('/show_rent2', [AdminController::class, 'show_rent2']);
/* show_buy2 */
Route::get('/show_buy2', [AdminController::class, 'show_buy2']);
/* show_Complain2 */
Route::get('/show_Complain2',[AdminController::class,'show_Complain2']);


/* admin controller */
/* show_users */
Route::get('/show_users', [AdminController::class, 'show_users']);
/* delete_users */
/* delete_user */
Route::get('/delete_user/{id}',[AdminController::class,'delete_user']);
/* add_estate */
Route::get('/add_estate',[AdminController::class,'add_estate']);
/* add_estate_data  */
Route::post('/add_estate_data',[AdminController::class,'add_estate_data']);
/* add_dealer */
Route::get('/add_dealer',[AdminController::class,'add_dealer']);

/* add_dealer_data  */
Route::post('/add_dealer_data',[AdminController::class,'add_dealer_data']);
/* edit_dealer */
Route::get('/edit_dealer/{id}',[AdminController::class,'edit_dealer']);
/* edit_dealer_data  */
Route::post('/edit_dealer_data',[AdminController::class,'edit_dealer_data']);
/* add_services_data */
Route::post('/add_services_data',[AdminController::class,'add_services_data']);
/* show_dealer */
Route::get('/show_dealer',[AdminController::class,'show_dealer']);
/* show_services */
Route::get('/show_services',[AdminController::class,'show_services']);
/* delete_services */
Route::get('/delete_services/{id}',[AdminController::class,'delete_services']);

/* show_Complain */
Route::get('/show_Complain',[AdminController::class,'show_Complain']);
/* delete_complain */
Route::get('/delete_complain/{id}',[AdminController::class,'delete_complain']);
/* show_contract */
Route::get('/show_contract',[AdminController::class,'show_contract']);
/* show_rent_contract */
Route::get('/show_rent_contract',[AdminController::class,'show_rent_contract']);
/* show_contract_trans */
Route::get('/show_contract_trans',[AdminController::class,'show_contract_trans']);
/* show_buy_contract */
Route::get('/show_buy_contract',[AdminController::class,'show_buy_contract']);
/* delete_contract   */
Route::get('/delete_contract/{id}',[AdminController::class,'delete_contract']);


/* delete_dealer */
Route::get('/delete_dealer/{id}',[AdminController::class,'delete_dealer']);
/* show_estate */
Route::get('/show_estate', [AdminController::class, 'show_estate']);
/* show_rent */
Route::get('/show_rent', [AdminController::class, 'show_rent']);
/* show_buy */
Route::get('/show_buy', [AdminController::class, 'show_buy']);
/* add_services */
Route::get('/add_services',[AdminController::class,'add_services']);
/* show_rent_orders */
Route::get('/show_rent_orders', [AdminController::class, 'show_rent_orders']);

/* show_sales_orders */
Route::get('/show_sales_orders', [AdminController::class, 'show_sales_orders']);

/* change_status */
Route::get('/change_status/{id}',[AdminController::class,'change_status']);
/* change_status_down */
Route::get('/change_status_down/{id}',[AdminController::class,'change_status_down']);
/* end_contract */
Route::get('/end_contract/{id}',[AdminController::class,'end_contract']);
/* start_contract */
Route::get('/start_contract/{id}',[AdminController::class,'start_contract']);

/* office admin */
/* edit_dealer */
Route::get('/edit_dealer1/{id}',[AdminController::class,'edit_dealer1']);
/* edit_dealer_data  */
Route::post('/edit_dealer_data1',[AdminController::class,'edit_dealer_data1']);
/* delete_dealer */
Route::get('/delete_dealer1/{id}',[AdminController::class,'delete_dealer1']);



/* delete_order */

Route::get('/delete_order/{id}',[AdminController::class,'delete_order']);













/* redirect */


/* logout */
Route::get('/logout', [HomeController::class, 'logout']);

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    
        Route::get('/dashboard', [HomeController::class, 'redirect']) ->name('dashboard');


});
