<?php

namespace App\Http\Controllers;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserController extends Controller
{
public function destroy(User $user) 
{
    if (!Auth::check() || !Auth::user()->isAdmin()) {
        abort(403, 'Anda tidak berhak menghapus user');
    }

    if ($user->id === Auth::id()) {
        return back()->with('error', 'Anda tidak boleh menghapus diri sendiri.');
    }

    $user->delete();

    return back()->with('success', 'User berhasil dihapus.');
}
}
