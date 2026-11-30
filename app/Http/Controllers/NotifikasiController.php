<?php

namespace App\Http\Controllers;

use App\Models\Notifikasi;
use Illuminate\Support\Facades\Auth;

class NotifikasiController extends Controller
{
    /**
     * Tandai satu notifikasi sebagai sudah dibaca lalu arahkan ke tautan terkait.
     */
    public function baca($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);

        if (!$notif->is_dibaca) {
            $notif->update(['is_dibaca' => true]);
        }

        if (!empty($notif->link_url)) {
            return redirect($notif->link_url);
        }

        return back();
    }

    /**
     * Tandai seluruh notifikasi milik pengguna yang sedang login sebagai sudah dibaca.
     */
    public function bacaSemua()
    {
        Notifikasi::where('user_id', Auth::id())
            ->where('is_dibaca', false)
            ->update(['is_dibaca' => true]);

        return back();
    }

    /**
     * Hapus satu notifikasi milik pengguna yang sedang login.
     */
    public function hapus($id)
    {
        $notif = Notifikasi::where('user_id', Auth::id())->findOrFail($id);
        $notif->delete();

        return back();
    }

    /**
     * Hapus seluruh notifikasi yang sudah dibaca milik pengguna yang sedang login.
     */
    public function bersihkanDibaca()
    {
        Notifikasi::where('user_id', Auth::id())
            ->where('is_dibaca', true)
            ->delete();

        return back();
    }
}
