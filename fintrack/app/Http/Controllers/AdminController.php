<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Feedback;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function dashboard(){
        $users = User::where('role','user')->get();
        $feedbacks = Feedback::orderBy('created_at','desc')->get();
        return view('admin.dash', compact('users','feedbacks'));
    }

    public function addUser(Request $request){
        $request->validate([
            'username'=>'required|string|unique:users,username',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|string|min:6'
        ]);
        User::create([
            'username'=>$request->username,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
            'role'=>'user'
        ]);
        return back()->with('success','User baru berhasil ditambahkan!');
    }

    public function blockUser(Request $request){
        $user = User::find($request->user_id);
        if($user) { $user->blocked = true; $user->save(); }
        return back()->with('success','User berhasil diblokir!');
    }

    public function replyFeedback(Request $request){
        $feedback = Feedback::find($request->feedback_id);
        if($feedback){
            $feedback->reply = $request->reply;
            $feedback->save();
        }
        return back()->with('success','Balasan terkirim!');
    }
}
