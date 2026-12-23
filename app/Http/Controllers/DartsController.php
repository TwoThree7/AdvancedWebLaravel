<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Player;
use Illuminate\Support\Facades\Auth;
class DartsController extends Controller
{
    public function index(){
         return view('darts.index');
    }
    public function game(){
        //return all players excluding the current player
        //this will be utilised to populate select input
        $players = Player::select('id', 'username', 'avatar')
        ->where('id', '!=', Auth::id())
        ->get();
                return view('darts.game',compact('players'));
    }
    public function profile(){
        return view('darts.profile');
    }
    public function login(){
        return view('darts.login');
    }
    public function register(){
        return view('darts.register');
    }
}
