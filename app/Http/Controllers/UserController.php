<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    public function account()
    {
        return redirect('/'); // Just go back to jd.blade.php
    }
}
