<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rules;
use Illuminate\View\View;
use App\Models\Scheme;
use App\Models\Service;
use Illuminate\Support\Facades\DB;




class RegisteredUserController extends Controller
{
    

public function create(): View
{
    $host = request()->getHost(); // e.g., nsdl.tpipay.ai
    $user = DB::table('users')->where('domain_name', $host)->first();
    $companyName = $user ? $user->company_name : 'TPiPay';

    $schemes = Scheme::all();
    $services = Service::where('active', 1)->orderBy('name')->get();

    return view('auth.register', compact('schemes', 'services', 'companyName'));
}
public function showRegisterForm()
{
    // Fetch all schemes from your DB
    $schemes = Scheme::all();

    // return the view with the variable
    return view('auth.register', compact('schemes'));
}

public function store(Request $request): RedirectResponse
{
    $request->validate([
        'name'            => ['nullable','string', 'max:255'],
        'iname'           => ['nullable','string', 'max:255'],
        'email'           => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'phone'           => ['nullable', 'string', 'max:15', 'unique:users,phone'],
        'password'        => ['required', 'confirmed', Rules\Password::defaults()],
        'role'            => ['required', 'string', 'in:reseller,staff,legal,account,enduser,support'],
        'company_name'    => ['nullable', 'string', 'max:255'],
        'domain_name'     => ['nullable', 'string', 'max:255'],
        'main_service'    => ['nullable', 'string'],
        'sub_service'     => ['nullable', 'string'],
        'provider'        => ['nullable', 'string'],
        'circle'          => ['nullable', 'string'],
        'monthly_cost'    => ['nullable', 'numeric', 'min:0'],
        'tenure'          => ['nullable', 'numeric', 'min:1'],
        'scheme_id'       => ['nullable', 'string'],
        'advance_payment' => ['nullable', 'numeric', 'min:0'],
        'setup_cost'      => ['nullable','numeric','min:0'],
        'discount_type'   => ['nullable','in:none,flat,percent'],
        'discount_value'  => ['nullable','numeric','min:0'],
    ]);

    if ($request->discount_type === 'percent' && $request->discount_value > 100) {
        return back()->withInput()->withErrors(['discount_value' => 'Percent discount cannot exceed 100%']);
    }

    $currentUser   = auth()->user();
    $parentId      = $currentUser ? $currentUser->id : null;
    $plainPassword = $request->password;

    $companyName = $currentUser ? $currentUser->company_name : $request->company_name;
    $domainName  = $currentUser ? $currentUser->domain_name : ($request->domain_name ?? request()->getHost());

    // Numbers
    $monthly  = (float) ($request->monthly_cost ?? 0);
    $tenure   = (int)   ($request->tenure ?? 1);
    $setup    = (float) ($request->setup_cost ?? 0);
    $advance  = (float) ($request->advance_payment ?? 0);

    // Compute
    $gross = ($monthly * $tenure) + $setup;
    $discountAmount = 0;
    if ($request->discount_type === 'percent') {
        $discountAmount = ($request->discount_value / 100) * $gross;
    } elseif ($request->discount_type === 'flat') {
        $discountAmount = (float) $request->discount_value;
    }
    if ($discountAmount > $gross) $discountAmount = $gross;
    $payable = max(0, $gross - $discountAmount - $advance);

    $servicesData = [
        'main_service'    => $request->main_service,
        'sub_service'     => $request->sub_service,
        'provider'        => $request->provider,
        'circle'          => $request->circle,
        'monthly_cost'    => $monthly,
        'tenure'          => $tenure,
        'scheme_id'       => $request->scheme_id,
        'setup_cost'      => $setup,
        'gross_amount'    => $gross,
        'discount_type'   => $request->discount_type,
        'discount_value'  => $request->discount_value,
        'discount_amount' => $discountAmount,
        'advance_payment' => $advance,
        'payable_amount'  => $payable,
    ];

    $user = User::create([
        'name'            => $request->name ?? $request->iname,
        'iname'           => $request->iname,
        'email'           => $request->email,
        'phone'           => $request->phone,
        'password'        => Hash::make($plainPassword),
        'role'            => $request->role,
        'parent_id'       => $parentId,
        'company_name'    => $companyName,
        'domain_name'     => $domainName,
        'services'        => json_encode($servicesData),
        'setup_cost'      => $setup,
        'advance_payment' => $advance,
        'discount_type'   => $request->discount_type ?? 'none',
        'discount_value'  => $request->discount_value ?? 0,
        'payable_amount'  => $payable,
        'status'          => 'pending',
        'is_paid'         => $request->role === 'enduser' ? 0 : 1,
    ]);

    event(new Registered($user));

    // ---------------- Notifications ----------------
    $acceptUrl = route('user.accept', $user->id);
    $sendFullNotification = in_array($user->role, ['enduser','reseller']);

    // ðŸ”¹ Fetch service details with description
    $mainService = $request->main_service ? \App\Models\Service::find($request->main_service) : null;
    $subService  = $request->sub_service ? \App\Models\Service::find($request->sub_service) : null;
    $provider    = $request->provider ? \App\Models\ServiceProvider::find($request->provider) : null;
    $circle      = $request->circle ? \App\Models\ServiceCircle::find($request->circle) : null;

    $mainServiceName = $mainService->name ?? 'N/A';
    $mainServiceDesc = $mainService->description ?? '-';

    $subServiceName  = $subService->name ?? 'N/A';
    $subServiceDesc  = $subService->description ?? '-';

    $providerName    = $provider->name ?? 'N/A';
    $circleName      = $circle->name ?? 'N/A';

    $discountLabel = $request->discount_type === 'percent'
        ? $request->discount_value . '%'
        : ($request->discount_type === 'flat' ? 'â‚¹'.$request->discount_value : 'N/A');

    $serviceSummary =
    "Main Service: {$mainServiceName}\n".
    "   ↓ {$mainServiceDesc}\n".
    "Sub Service: {$subServiceName}\n".
    "   ↓ {$subServiceDesc}\n".
    "Provider: {$providerName}\n".
    "Circle: {$circleName}\n".
    "Monthly Cost: ₹".number_format($monthly,2)."\n".
    "Tenure: {$tenure} months\n".
    "Setup Cost: ₹".number_format($setup,2)."\n".
    "Gross: ₹".number_format($gross,2)."\n".
    "Discount: {$discountLabel} (₹".number_format($discountAmount,2).")\n".
    "Advance Paid: ₹".number_format($advance,2)."\n".
    "Payable: ₹".number_format($payable,2);

    // WhatsApp
if ($user->phone && config('services.whatsapp.url') && config('services.whatsapp.token')) {
    $phone = strlen($user->phone) === 10 ? '91'.$user->phone : $user->phone;

    if (in_array($user->role, ['enduser', 'reseller'])) {
        // ✅ Send full service summary
        $whatsAppMessage = "Hello {$user->iname},\n\n".
            "Your account has been created on *https://{$domainName}*.\n\n".
            "Here are your service details:\n".
            "────────────────────────────\n".
            "{$serviceSummary}\n".
            "────────────────────────────\n\n".
            "🔗 Login: https://{$domainName}/login\n📧 ID: {$user->email}\n🔑 Password: {$plainPassword}\n\n".
            "📞 Support:\nEmail: support@tpipay.ai\nPhone: +91 9040888400";
    } else {
        // ✅ Send only login details
        $whatsAppMessage = "Hello {$user->iname},\n\n".
            "Your account has been created on *https://{$domainName}*.\n\n".
            "Here are your login credentials:\n".
            "────────────────────────────\n".
            "🔗 Login: https://{$domainName}/login\n📧 ID: {$user->email}\n🔑 Password: {$plainPassword}\n".
            "────────────────────────────\n\n".
            "📞 Support:\nEmail: support@tpipay.ai\nPhone: +91 9040888400";
    }

    try {
        Http::timeout(10)->post(config('services.whatsapp.url'), [
            'api_token' => config('services.whatsapp.token'),
            'mobile'    => $phone,
            'message'   => $whatsAppMessage,
        ]);
    } catch (\Exception $e) {
        \Log::error('WhatsApp send error', ['msg'=>$e->getMessage()]);
    }
}

// Email
if ($user->email) {
    try {
        if (in_array($user->role, ['enduser', 'reseller'])) {
            // ✅ Send full service summary email
            Mail::send('emails.service_summary', [
                'user'           => $user,
                'password'       => $plainPassword,
                'acceptUrl'      => $acceptUrl,
                'summary'        => $servicesData,
                'mainService'    => $mainServiceName,
                'mainServiceDesc'=> $mainServiceDesc,
                'subService'     => $subServiceName,
                'subServiceDesc' => $subServiceDesc,
                'provider'       => $providerName,
                'circle'         => $circleName,
                'discountLabel'  => $discountLabel,
                'discountAmount' => $discountAmount,
                'gross'          => $gross,
                'payable'        => $payable,
            ], function ($mail) use ($user) {
                $mail->to($user->email)->subject("TPiPay - Service Summary & Login");
            });
        } else {
            // ✅ Send only credentials email
            Mail::raw(
                "Hello {$user->iname},\n\n".
                "Your account has been created on https://{$domainName}.\n\n".
                "Here are your login credentials:\n".
                "Login: https://{$domainName}/login\n".
                "ID: {$user->email}\n".
                "Password: {$plainPassword}\n\n".
                "Support: support@tpipay.ai | +91 9040888400",
                function ($mail) use ($user) {
                    $mail->to($user->email)->subject("TPiPay - Login Credentials");
                }
            );
        }
    } catch (\Exception $e) {
        \Log::error('Email send error', ['msg'=>$e->getMessage()]);
    }
}
return redirect()->route('admin.dashboard')
        ->with('success','User registered successfully. Credentials sent via Email & WhatsApp.');
}


}
