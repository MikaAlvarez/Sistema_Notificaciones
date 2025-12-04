<?php

namespace App\Http\Controllers;

use App\Events\GlobalNotificationEvent;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function enviarGlobal(Request $request)
    {
       broadcast(new GlobalNotificationEvent($request->mensaje));

      return back()->with('ok', 'Notificación enviada');
    }

}
