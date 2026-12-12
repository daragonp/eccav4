<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationSetting;
use App\Services\BrebQrService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Str;

class DonateController extends Controller
{
    public function index(BrebQrService $brebQrService)
    {
        $description = 'Procesamiento de pagos con PayU';
        $merchantId = config('services.payu.merchant');
        $accountId = config('services.payu.account_id');
        $brebQr = $brebQrService->resolve();
        $campaign = DonationSetting::current();
        $payuReady = filled(config('services.payu.api_key')) && filled(config('services.payu.merchant_id'));

        return response()
            ->view('donate', compact('description', 'merchantId', 'accountId', 'brebQr', 'campaign', 'payuReady'))
            ->header('X-Frame-Options', 'SAMEORIGIN')
            ->header('X-Content-Type-Options', 'nosniff')
            ->header('Referrer-Policy', 'strict-origin-when-cross-origin')
            ->header('Content-Security-Policy', "frame-ancestors 'self'");
    }

    public function create(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:64',
            'donate'  => 'required|numeric|min:100',
            'email'   => 'required|email|max:64',
            'phone'   => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'message' => 'nullable|string|max:500',
        ]);

        $donor = new Donation();
        $donor->reference = $this->nextNumericReference();
        $donor->method = 'payu';
        $donor->status = 'pending';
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
        $frase = md5($apikey . $comodin . $mercado . $comodin . $donor->reference . $comodin . $total . $comodin . $moneda);

        $url = config('services.payu.base_url');

        return Redirect::to($url)->with(compact('frase'));
    }

    public function reportBreb(Request $request)
    {
        $campaign = DonationSetting::current();
        abort_unless((bool) $campaign->show_report_form, 404);

        $validated = $request->validate([
            'name'         => 'required|string|max:64',
            'amount'       => 'required|integer|min:1000|max:100000000',
            'receipt_code' => 'nullable|string|max:64',
            'email'        => 'nullable|email|max:64',
            'phone'        => 'nullable|string|max:20',
            'message'      => 'nullable|string|max:500',
        ], [
            'name.required'   => 'Ingresa tu nombre o el de tu familia.',
            'amount.required' => 'Ingresa el monto aproximado de tu aporte.',
            'amount.min'      => 'El monto mínimo registrable es $1.000 COP.',
        ]);

        $donation = Donation::create([
            'reference'    => $this->nextBrebReference(),
            'method'       => 'breb',
            'status'       => 'pending',
            'name'         => $validated['name'],
            'amount'       => (int) $validated['amount'],
            'receipt_code' => $validated['receipt_code'] ?? null,
            'email'        => $validated['email'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'message'      => $validated['message'] ?? null,
        ]);

        return redirect(route('donate') . '#reportar-breb')
            ->with('breb_reported', [
                'reference' => $donation->reference,
                'name'      => $donation->name,
                'amount'    => number_format($donation->amount, 0, ',', '.'),
            ]);
    }

    private function nextNumericReference(): string
    {
        $maxNumeric = DB::table('donations')
            ->pluck('reference')
            ->filter(fn ($ref) => is_string($ref) && ctype_digit($ref))
            ->map(fn ($ref) => (int) $ref)
            ->max();

        $next = $maxNumeric ? ($maxNumeric + 1) : 1;

        return str_pad((string) $next, 8, '0', STR_PAD_LEFT);
    }

    private function nextBrebReference(): string
    {
        do {
            $ref = 'BREB-' . strtoupper(Str::random(7));
        } while (Donation::where('reference', $ref)->exists());

        return $ref;
    }
}
