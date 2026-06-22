<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\SubscriptionController;
use App\Http\Controllers\GoCardlessController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ForgotPasswordController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::get('/clearcache',function(){
//     Artisan::call('config:cache');
//     dd('Cleared');
// });
Route::get('/',[HomeController::class,'index'])->name('home');
Route::get('/aboutus',[HomeController::class,'about_us'])->name('about_us');
Route::get('/registrationform',[HomeController::class,'registration_form'])->name('registration_form');
Route::post('/registrationform',[HomeController::class,'registration_form_post'])->name('registration_form_post');
Route::get('/login',[HomeController::class,'login'])->name('login');
Route::post('/login',[HomeController::class,'login_post'])->name('login_post');
Route::get('/logout',[HomeController::class,'logout'])->name('logout');
Route::get('/propertiesinvest',[HomeController::class,'propertiesinvest'])->name('propertiesinvest');
Route::get('/investments',[HomeController::class,'investments'])->name('investments');
Route::get('/emailverification/{id}/{token}',[HomeController::class,'email_verification_form'])->name('email_verification_form');
Route::post('/emailverification/{id}',[HomeController::class,'email_verification'])->name('email_verification');
Route::get('/propertydescription/{id}',[HomeController::class,'property_description'])->name('property_description');
Route::get('/checkEmail',[HomeController::class,'checkEmail'])->name('checkEmail');
Route::get('/forgotpassword',[ForgotPasswordController::class,'forgot_password_form'])->name('forgot_password_form');
Route::post('/forgotpassword',[ForgotPasswordController::class,'forgot_password_form_post'])->name('forgot_password_form_post');
Route::get('passwordreset/{email}/{token}',[ForgotPasswordController::class,'password_reset_form'])->name('password_reset_form');
Route::post('passwordreset/{email}',[ForgotPasswordController::class,'password_reset_form_post'])->name('password_reset_form_post');


Route::group(['middleware' => ['UserStatusCheck']], function() {
    Route::get('/profile',[HomeController::class,'profile'])->name('profile');
    Route::post('/investproperty',[HomeController::class,'invest_property'])->name('invest_property');
    Route::put('/investpropertymore',[HomeController::class,'invest_property_more'])->name('invest_property_more');
    Route::post('/addfunds',[HomeController::class,'add_funds'])->name('add_funds');
    Route::get('/payment',[GoCardlessController::class,'payment_form'])->name('payment_form');
    Route::post('/payment',[GoCardlessController::class,'payment_gocardless'])->name('payment_gocardless');
    Route::get('/bankinfoedit',[UserController::class,'bank_info_edit'])->name('bank_info_edit');
    Route::put('/bankinfoedit',[UserController::class,'bank_info_edit_post'])->name('bank_info_edit_post');
});

Route::group(['prefix' => 'admin','middleware' => ['AdminCheck']], function() {
    Route::get('/dashboard',[AdminController::class,'index'])->name('dashboard');
    Route::get('/registration',[AdminController::class,'registration'])->name('registration');
    Route::get('/userinvestments/{id}',[AdminController::class,'user_investments'])->name('user_investments');
    Route::post('/userprofit',[AdminController::class,'user_profit'])->name('user_profit');
    Route::get('/registrationdetail/{id}',[AdminController::class,'registration_detail'])->name('registration_detail');
    Route::get('/userstatusupdate/{id}',[AdminController::class,'user_status_update'])->name('user_status_update');
    Route::get('/properties',[PropertyController::class,'index'])->name('properties');
    Route::get('/addproperty',[PropertyController::class,'add_property'])->name('add_property');
    Route::post('/addproperty',[PropertyController::class,'add_property_post'])->name('add_property_post');
    Route::get('/editproperty/{id}',[PropertyController::class,'edit_property'])->name('edit_property');
    Route::put('/editproperty/{id}',[PropertyController::class,'edit_property_post'])->name('edit_property_post');
    Route::get('/deleteproperty/{id}',[PropertyController::class,'delete_property'])->name('delete_property');
    Route::get('/details_property/{id}',[PropertyController::class,'details_property'])->name('details_property');
    Route::get('/investments',[AdminController::class,'investments_admin'])->name('investments_admin');
});

Route::post('/webhooks/gocardless',[GoCardlessController::class,'gocardlessWebhook'])->name('gocardlessWebhook');
Route::put('/markasread',[HomeController::class,'mark_as_read'])->name('mark_as_read');