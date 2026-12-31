<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Rules\Turnstile;
use App\Services\EmailOtpService;
use App\Support\PhoneNumber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request, EmailOtpService $otp): RedirectResponse
    {

        $request->validate(
            ['cf-turnstile-response' => Turnstile::rules()],
            [],
            ['cf-turnstile-response' => __('التحقق الأمني')]
        );

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                // يُرفض فقط إذا كان البريد مسجّلاً بحساب موثّق (بريد أو SMS)
                Rule::unique(User::class)->where(fn($q) => $q->where(
                    fn($w) => $w->whereNotNull('email_verified_at')->orWhereNotNull('phone_verified_at')
                )),
            ],
            'whatsapp' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
            'verify_via' => ['required', Rule::in(['email', 'sms'])],
        ], [], [
            'whatsapp' => __('رقم واتساب'),
            'phone' => __('رقم الهاتف'),
            'verify_via' => __('طريقة التحقق'),
        ]);

        $channel = $request->input('verify_via');

        if (
            $channel === 'sms'
            && (! config('sms.enabled') || ! PhoneNumber::firstSyrianMobile($request->whatsapp, $request->phone))
        ) {
            throw ValidationException::withMessages([
                'verify_via' => __('التحقق بالرسالة النصية متاح فقط لأرقام الجوال السورية. اختر البريد الإلكتروني أو أدخل رقماً سورياً.'),
            ]);
        }

        // حد لعدد مرات التسجيل بنفس البريد
        $key = 'register:' . sha1($request->email);
        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'email' => __('تم تجاوز عدد المحاولات لهذا البريد، حاول لاحقاً.'),
            ]);
        }
        RateLimiter::hit($key, 3600);

        // حساب غير موثّق بنفس البريد: يُستبدل
        User::where('email', $request->email)
            ->whereNull('email_verified_at')
            ->whereNull('phone_verified_at')
            ->delete();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::login($user);

        // الإرسال مباشرة بالطريقة المختارة (بدل حدث Registered الذي كان سيرسل إيميلاً دائماً)
        $result = $otp->send($user, $channel);

        return redirect()->route('verification.notice')
            ->with('otp_channel', $channel)
            ->with('otp_status', $result === 'sent' ? null : $result);
    }
}
