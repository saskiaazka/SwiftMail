<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\WelcomeMail;
class EmailsController extends Controller
{
    //
    public function WelcomeEmail()
    {

        Mail::to('saskia4zka@gmail.com')->send(new WelcomeMail());

        return 'email sent succesfully';


    }
}
