<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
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

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => [
                'required', 'string', 'lowercase', 'email', 'max:255',
                // يُرفض فقط إذا كان البريد مسجّلاً بحساب موثّق
                Rule::unique(User::class)->where(fn ($q) => $q->whereNotNull('email_verified_at')),
            ],
            'whatsapp' => ['required', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'phone' => ['nullable', 'string', 'regex:/^\+?[0-9]{8,15}$/'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ], [], ['whatsapp' => __('رقم واتساب'), 'phone' => __('رقم الهاتف')]);

        // حد لعدد مرات التسجيل بنفس البريد (حماية من إغراق بريد شخص برسائل)
        $key = 'register:'.sha1($request->email);
        if (RateLimiter::tooManyAttempts($key, 3)) {
            throw ValidationException::withMessages([
                'email' => __('تم تجاوز عدد المحاولات لهذا البريد، حاول لاحقاً.'),
            ]);
        }
        RateLimiter::hit($key, 3600);

        // حساب غير موثّق بنفس البريد (محاولة سابقة أو خطأ بالكتابة): يُستبدل
        User::where('email', $request->email)->whereNull('email_verified_at')->delete();

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'whatsapp' => $request->whatsapp,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        event(new Registered($user)); // يرسل كود التحقق
        Auth::login($user);

        return redirect()->route('verification.notice');
    }
}