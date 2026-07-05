<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $remaining = $user->getRemainingProjects();
        $isUnlimited = $user->isUnlimited();

        return view('subscription.index', compact('user', 'remaining', 'isUnlimited'));
    }

    public function whatsapp()
    {
        $user = Auth::user();
        $message = "Bonjour, je souhaite m'abonner à l'offre illimitée de {{ config('app.name') }} (20$/mois). Mon email : " . $user->email;
        $whatsappUrl = 'https://wa.me/22395753061?text=' . urlencode($message);
        return redirect($whatsappUrl);
    }
}