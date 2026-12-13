<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Route;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Session;

class Security
{
    public function handle($request, Closure $next)
    {
        $securityDataSession = Session::get('securityData');

        if ($securityDataSession && ($securityDataSession['status'] == 'not_verified' || $securityDataSession['status'] == 'multiple_domain')) {
            if ($request->is('admin')) {
                return $next($request);
            }
            return redirect()->route('back.dashboard');
        }

        if ($request->is('admin')) {

            $route = Route::getRoutes()->match($request);

            if ($route && $route->getName()) {

                $domain = request()->getHost();

                try {
                    $client = new Client();
                    $response = $client->post('https://support.Oxtech.uk.com/api/clients/verify', [
                        'verify' => false,
                        'form_params' => [
                            'domin_url' => $domain,
                        ]
                    ]);

                    $responseBody = json_decode($response->getBody(), true);

                    if ($responseBody && $responseBody['status']) {
                        Session::put('securityData', $responseBody);
                    }
                } catch (\Throwable $e) {
                    \Log::error("Security Middleware API error: " . $e->getMessage());
                }
            }

            $securityDataSession2 = Session::get('securityData');

            if ($securityDataSession2 && ($securityDataSession2['status'] == 'not_verified' || $securityDataSession2['status'] == 'multiple_domain')) {
                if ($request->is('admin')) {
                    return $next($request);
                }
                return redirect()->route('back.dashboard');
            }
        }

        return $next($request);
    }
}
