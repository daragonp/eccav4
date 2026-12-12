<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\DonationSetting;
use App\Services\BrebQrService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminDonationController extends Controller
{
    public function index(Request $request, BrebQrService $brebQrService)
    {
        $q = trim((string) $request->query('q', ''));
        $method = trim((string) $request->query('method', ''));
        $status = trim((string) $request->query('status', ''));

        $donations = collect();
        $kpis = [
            'verified_total' => 0,
            'verified_count' => 0,
            'pending_count'  => 0,
            'month_total'    => 0,
            'breb_count'     => 0,
            'payu_count'     => 0,
        ];

        if (Schema::hasTable('donations')) {
            $query = Donation::with('verifier')->latest('id');
            $this->applyFilters($query, $q, $method, $status);
            $donations = $query->paginate(20)->withQueryString();

            $monthStart = Carbon::now()->startOfMonth();

            $kpis = [
                'verified_total' => (int) Donation::where('status', 'verified')->sum('amount'),
                'verified_count' => (int) Donation::where('status', 'verified')->count(),
                'pending_count'  => (int) Donation::where('status', 'pending')->count(),
                'month_total'    => (int) Donation::where('status', 'verified')
                    ->where('created_at', '>=', $monthStart)
                    ->sum('amount'),
                'breb_count'     => (int) Donation::where('method', 'breb')->count(),
                'payu_count'     => (int) Donation::where('method', 'payu')->count(),
            ];
        }

        $brebQr = $brebQrService->resolve();
        $brebConfig = [
            'key'           => (string) (config('services.breb.key') ?: '@EMANCIPACION'),
            'holder'        => (string) (config('services.breb.holder') ?: 'Emancipación Comunidad Cristiana Afro'),
            'qr_image_path' => (string) (config('services.breb.qr_image_path') ?: ''),
            'has_sha256'    => (bool) preg_match('/^[a-f0-9]{64}$/i', (string) config('services.breb.qr_sha256')),
        ];

        $campaign = DonationSetting::current();
        $payuReady = filled(config('services.payu.api_key')) && filled(config('services.payu.merchant_id'));

        return view('admin.donations.index', compact(
            'donations',
            'kpis',
            'q',
            'method',
            'status',
            'brebQr',
            'brebConfig',
            'campaign',
            'payuReady'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'         => 'required|string|max:64',
            'amount'       => 'required|integer|min:100|max:500000000',
            'method'       => 'required|in:breb,manual',
            'status'       => 'required|in:pending,verified',
            'receipt_code' => 'nullable|string|max:64',
            'email'        => 'nullable|email|max:64',
            'phone'        => 'nullable|string|max:20',
            'message'      => 'nullable|string|max:500',
            'admin_notes'  => 'nullable|string|max:1000',
        ]);

        $prefix = $validated['method'] === 'breb' ? 'BREB-' : 'MAN-';
        do {
            $reference = $prefix . strtoupper(Str::random(7));
        } while (Donation::where('reference', $reference)->exists());

        $isVerified = $validated['status'] === 'verified';

        Donation::create([
            'reference'    => $reference,
            'method'       => $validated['method'],
            'status'       => $validated['status'],
            'name'         => $validated['name'],
            'amount'       => (int) $validated['amount'],
            'receipt_code' => $validated['receipt_code'] ?? null,
            'email'        => $validated['email'] ?? null,
            'phone'        => $validated['phone'] ?? null,
            'message'      => $validated['message'] ?? null,
            'admin_notes'  => $validated['admin_notes'] ?? null,
            'verified_at'  => $isVerified ? now() : null,
            'verified_by'  => $isVerified ? auth()->id() : null,
        ]);

        return redirect()->route('admin.donations.index')
            ->with('success', "Aporte registrado correctamente con referencia {$reference}.");
    }

    public function updateStatus(Request $request, int $id)
    {
        $donation = Donation::findOrFail($id);

        $validated = $request->validate([
            'status'      => 'required|in:pending,verified,rejected',
            'admin_notes' => 'nullable|string|max:1000',
        ]);

        $donation->status = $validated['status'];
        if (array_key_exists('admin_notes', $validated)) {
            $donation->admin_notes = $validated['admin_notes'];
        }

        if ($validated['status'] === 'verified') {
            $donation->verified_at = now();
            $donation->verified_by = auth()->id();
        } else {
            $donation->verified_at = null;
            $donation->verified_by = null;
        }

        $donation->save();

        return redirect()->back()
            ->with('success', "Estado de {$donation->reference} actualizado a " . ($donation->status_label) . '.');
    }

    public function destroy(int $id)
    {
        $donation = Donation::findOrFail($id);
        $ref = $donation->reference;
        $donation->delete();

        return redirect()->back()
            ->with('success', "Registro {$ref} eliminado del historial.");
    }

    public function updateCampaign(Request $request)
    {
        $validated = $request->validate([
            'hero_badge'           => 'required|string|max:120',
            'hero_title'           => 'required|string|max:255',
            'hero_description'     => 'required|string|max:2000',
            'verse_text'           => 'required|string|max:1000',
            'verse_reference'      => 'required|string|max:120',
            'campaign_image_file'  => 'nullable|image|mimes:jpg,jpeg,png,webp|max:4096',
            'reset_campaign_image' => 'nullable|boolean',
            'show_report_form'     => 'nullable|boolean',
            'show_payu_form'       => 'nullable|boolean',
        ]);

        $record = DonationSetting::query()->latest('id')->first() ?? new DonationSetting(DonationSetting::defaults());

        $record->hero_badge = $validated['hero_badge'];
        $record->hero_title = $validated['hero_title'];
        $record->hero_description = $validated['hero_description'];
        $record->verse_text = $validated['verse_text'];
        $record->verse_reference = $validated['verse_reference'];
        $record->show_report_form = $request->boolean('show_report_form');
        $record->show_payu_form = $request->boolean('show_payu_form');
        $record->updated_by = auth()->id();

        if ($request->boolean('reset_campaign_image')) {
            $this->deleteOldCustomCampaignImage($record->campaign_image);
            $record->campaign_image = DonationSetting::defaults()['campaign_image'];
        } elseif ($request->hasFile('campaign_image_file')) {
            $dir = public_path('images/donate');
            File::ensureDirectoryExists($dir);

            $file = $request->file('campaign_image_file');
            $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
            $filename = 'campaign-promo-' . now()->format('YmdHis') . '-' . Str::lower(Str::random(5)) . '.' . $ext;
            $file->move($dir, $filename);

            $this->deleteOldCustomCampaignImage($record->campaign_image);
            $record->campaign_image = 'images/donate/' . $filename;
        }

        $record->save();
        DonationSetting::flushCache();

        return redirect()->route('admin.donations.index')
            ->with('success', 'Campaña pública de /donate actualizada correctamente.');
    }

    public function exportCsv(Request $request): StreamedResponse
    {
        $q = trim((string) $request->query('q', ''));
        $method = trim((string) $request->query('method', ''));
        $status = trim((string) $request->query('status', ''));

        $query = Donation::with('verifier')->latest('id');
        $this->applyFilters($query, $q, $method, $status);
        $rows = $query->get();

        $filename = 'donaciones-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($rows) {
            $out = fopen('php://output', 'w');
            // UTF-8 BOM para Excel
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, [
                'Referencia',
                'Método',
                'Estado',
                'Donante',
                'Monto COP',
                'Comprobante',
                'Correo',
                'Teléfono',
                'Petición / Mensaje',
                'Notas internas',
                'Verificado por',
                'Fecha verificación',
                'Fecha registro',
            ]);

            foreach ($rows as $row) {
                fputcsv($out, [
                    $this->safeCsv($row->reference),
                    $this->safeCsv($row->method_label),
                    $this->safeCsv($row->status_label),
                    $this->safeCsv($row->name),
                    (int) $row->amount,
                    $this->safeCsv($row->receipt_code),
                    $this->safeCsv($row->email),
                    $this->safeCsv($row->phone),
                    $this->safeCsv($row->message),
                    $this->safeCsv($row->admin_notes),
                    $this->safeCsv($row->verifier?->name),
                    $row->verified_at?->format('Y-m-d H:i') ?? '',
                    $row->created_at?->format('Y-m-d H:i') ?? '',
                ]);
            }

            fclose($out);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function applyFilters($query, string $q, string $method, string $status): void
    {
        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $like = '%' . $q . '%';
                $sub->where('reference', 'like', $like)
                    ->orWhere('name', 'like', $like)
                    ->orWhere('email', 'like', $like)
                    ->orWhere('phone', 'like', $like)
                    ->orWhere('receipt_code', 'like', $like)
                    ->orWhere('message', 'like', $like);
            });
        }

        if (in_array($method, array_keys(Donation::METHODS), true)) {
            $query->where('method', $method);
        }

        if (in_array($status, array_keys(Donation::STATUSES), true)) {
            $query->where('status', $status);
        }
    }

    private function deleteOldCustomCampaignImage(?string $relativePath): void
    {
        if (! $relativePath || ! str_starts_with($relativePath, 'images/donate/campaign-promo-')) {
            return;
        }

        $protected = ltrim((string) config('services.breb.qr_image_path'), '/');
        if ($relativePath === $protected || $relativePath === 'images/donate/bre-b-emancipacion.jpg') {
            return;
        }

        $full = public_path($relativePath);
        if (is_file($full)) {
            @unlink($full);
        }
    }

    private function safeCsv(?string $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }

        return $str;
    }
}
