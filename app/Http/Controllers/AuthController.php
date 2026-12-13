<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'first_pass_id' => ['required', 'string', 'regex:/^\d{1,20}$/'],
            'password' => ['required', 'string'],
        ], [
            'first_pass_id.required' => 'กรุณากรอกรหัสประจำตัว',
            'first_pass_id.regex' => 'รหัสประจำตัวต้องเป็นตัวเลขเท่านั้น',
            'password.required' => 'กรุณากรอกรหัสผ่าน',
        ]);

        $throttleKey = Str::lower($validated['first_pass_id']).'|'.$request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return back()
                ->withErrors(['first_pass_id' => "พยายามเข้าสู่ระบบผิดพลาดหลายครั้ง กรุณารออีก {$seconds} วินาที"])
                ->onlyInput('first_pass_id');
        }

        if (! Auth::attempt([
            'first_pass_id' => $validated['first_pass_id'],
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withErrors(['first_pass_id' => 'รหัสประจำตัวหรือรหัสผ่านไม่ถูกต้อง'])
                ->onlyInput('first_pass_id');
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        $user = Auth::user();
        $welcomeMessage = match ($user->role) {
            'admin' => 'เข้าสู่ระบบผู้ดูแลสำเร็จ',
            'teacher' => 'เข้าสู่ระบบคุณครูสำเร็จ',
            default => 'เข้าสู่ระบบนักเรียนสำเร็จ',
        };

        return redirect()
            ->route($user->dashboardRoute())
            ->with('success', $welcomeMessage);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')->with('success', 'ออกจากระบบเรียบร้อยแล้ว');
    }

    public function showPasswordForm(): View
    {
        return view('account.password');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'กรุณากรอกรหัสผ่านปัจจุบัน',
            'password.required' => 'กรุณากรอกรหัสผ่านใหม่',
            'password.min' => 'รหัสผ่านใหม่ต้องมีอย่างน้อย 6 ตัวอักษร',
            'password.confirmed' => 'ยืนยันรหัสผ่านใหม่ไม่ตรงกัน',
        ]);

        $user = $request->user();

        if (! Hash::check($validated['current_password'], $user->password)) {
            return back()->withErrors(['current_password' => 'รหัสผ่านปัจจุบันไม่ถูกต้อง']);
        }

        $user->update(['password' => $validated['password']]);
        $request->session()->regenerate();

        return redirect()
            ->route($user->dashboardRoute())
            ->with('success', 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว');
    }
}
