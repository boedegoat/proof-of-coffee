<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\TestMail;

class MailController extends Controller
{
    //

    public function index()
    {
        Mail::to("marcellinomarvell28@gmail.com")->send(new TestMail());
        dd("Email Sent Successfully");
    }
}
