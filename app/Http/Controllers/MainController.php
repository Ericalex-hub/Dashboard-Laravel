<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class MainController extends Controller {

    public function index():View {
        return view('app.bootstrap.dashboard');
    }
    
    public function charts():View {
        return view('app.bootstrap.charts');
    }
    
    public function error():View {
        return view('app.bootstrap.error');
    }

    public function blank():View {
        return view('app.bootstrap.blank');
    }

    public function buttoms():View {
        return view('app.bootstrap.buttoms');
    }

    public function cards():View {
        return view('app.bootstrap.cards');
    }

    public function password():View {
        return view('app.bootstrap.password');
    }

    public function login():View {
        return view('app.bootstrap.login');
    }

    public function register():View {
        return view('app.bootstrap.register');
    }

    public function tables():View {
        return view('app.bootstrap.tables');
    }

    public function animation_util():View {
        return view('app.bootstrap.animation_util');
    }

    public function border_util():View {
        return view('app.bootstrap.border_util');
    }

    public function color_util():View {
        return view('app.bootstrap.color_util');
    }

    public function other_util():View {
        return view('app.bootstrap.other_util');
    }

}
