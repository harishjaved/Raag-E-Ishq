<?php

namespace App\Http\Middleware;

use App\Support\BookingWindow;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final class RestrictBookingHours
{
    public function handle(Request $request, Closure $next): Response
    {
        $bookingWindow = BookingWindow::current();

        if ($bookingWindow['open']) {
            return $next($request);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $bookingWindow['message'],
                'booking_window' => $bookingWindow,
            ], 403);
        }

        return redirect()->to(route('event.show') . '#register');
    }
}
