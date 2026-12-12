<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Services\BrebQrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;

class DonateController extends Controller
{
    public function index(BrebQrService $brebQrService)
    {
        $description = 'Procesamiento de pagos con PayU';
        $merchantId = config('services.payu.merchant');
        $accountId = config('services.payu.account_id');
        $brebQr = $brebQrService->resolve();

        return response()
            ->view('donate', compact('description', 'merchantId', 'accountId', 'brebQr'))
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->header('Content-Security-Policy', "frame-ancestors 'self'");
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:64',
            'donate' => 'required|numeric|min:100',
            'email' => 'required|email|max:64',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:500',
        ]);

        $donor = new Donation();
        $latestReference = DB::table('donations')->orderBy('reference', 'desc')->value('reference');
        $nextReference = $latestReference ? ((int) $latestReference) + 1 : 1;

        $donor->reference = str_pad($nextReference, 8, '0', STR_PAD_LEFT);
        $donor->name = $validated['name'];
        $donor->amount = (int) $validated['donate'];
        $donor->email = $validated['email'];
        $donor->phone = $validated['phone'] ?? null;
        $donor->address = $validated['address'] ?? null;
        $donor->message = $validated['message'] ?? null;
        $donor->save();

        $apikey = config('services.payu.api_key');
        $mercado = config('services.payu.merchant_id');
        $total = $donor->amount;
        $moneda = 'COP';
        $comodin = '~';
        $frase = md5($apikey.$comodin.$mercado.$comodin.$donor->reference.$comodin.$total.$comodin.$moneda);

        $url = config('services.payu.base_url');

        return Redirect::to($url)->with(compact('frase'));
    }
}
