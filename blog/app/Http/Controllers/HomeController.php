<?php
 
namespace App\Http\Controllers;
 
use DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    
   public function mail()
{
    echo phpinfo();
    // Mail::send('emails.myTestMail', function($message) {
    //     $message->to('sksureshkannait@gmail.com');
    //     $message->subject('Mailgun Testing');
    // });
    // dd('Mail Send Successfully');
}

}