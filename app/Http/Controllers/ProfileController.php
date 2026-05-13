<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use App\Models\TicketPurchases;

class ProfileController extends Controller
{
    public function index(){
        $user = auth()->user();
        $purchases = TicketPurchases::with('ticket')
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        return view('profile', compact('user', 'purchases'));
    }

    public function update(Request $request){
        $user = auth()->user();
        
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:20',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if($request -> hasFile('photo')){
            
            if($user->photo){
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('profiles', 'public');
        }

        $user ->name = $request->name;
        $user->phone = $request->phone;
        $user->save();

        return redirect()->back()->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request){
        $user = auth()->user();

        $request -> validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        $user->password = Hash::make($request->new_password);
        $user->save();

        return back()->with('success', 'Password Berhasil diubah!!');
    }

    Public function updateLanguage(Request $request)
    {
        $request->validate([
            'language' => 'required|in:id,en',
        ]);

        $user = Auth::user();
        $user->language = $request->language;
        $user->save();

        session(['locale' => $request->language]);

        return back()->with('success', 'Bahasa berhasil diubah!');
    }

    public function logout (Request $request){
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}
