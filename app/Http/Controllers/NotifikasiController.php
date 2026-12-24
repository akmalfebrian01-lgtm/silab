<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    /**
     * Isi lonceng siswa/guru yang sedang login.
     */
    public function index(Request $request)
    {
        $user = $request->user();

        return response()->json([
            'count' => $user->unreadNotifications()->count(),
            'html' => view('partials.notifikasi_list', [
                'notifikasis' => $user->notifications()->take(10)->get(),
            ])->render(),
        ]);
    }

    public function tandaiDibaca(Request $request)
    {
        $request->user()->unreadNotifications()->update(['read_at' => now()]);

        return response()->json(['count' => 0]);
    }
}
