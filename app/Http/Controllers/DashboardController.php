<?php

namespace App\Http\Controllers;

use App\Models\ChMessage;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(){
        $userId = Auth::id();

        $jumlahChatMasuk = ChMessage::where('to_id', $userId)
            ->distinct('from_id')
            ->count('from_id');

        $jumlahChatKeluar = ChMessage::where('from_id', $userId)
            ->distinct('to_id')
            ->count('to_id');

        $topChat = ChMessage::select('to_id', DB::raw('COUNT(*) as total'))
            ->where('from_id', $userId)
            ->groupBy('to_id')
            ->orderByDesc('total')
            ->with('toUser') // relasi
            ->first();

        // dd($topChat);

        return view('dashboard', compact('jumlahChatKeluar','jumlahChatMasuk', 'topChat'));
    }
}
