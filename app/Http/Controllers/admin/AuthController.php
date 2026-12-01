<?php

namespace App\Http\Controllers\admin;

use App\Enums\IsAdmin;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Auth\AdminLoginRequest;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

/**
 * کنترلر احراز هویت مدیران سامانه
 */
class AuthController extends Controller
{
    /**
     * نمایش فرم ورود مدیر
     *
     * @return View|RedirectResponse
     */
    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check() && Auth::user()->role?->is_admin === IsAdmin::True) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    /**
     * پردازش ورود مدیر و بررسی نقش ادمین
     *
     * @param AdminLoginRequest $request
     * @return RedirectResponse
     */
    public function login(AdminLoginRequest $request): RedirectResponse
    {
        try {
            $credentials = $request->only('username', 'password');
            $remember = $request->boolean('remember');

            if (Auth::attempt($credentials, $remember)) {
                /** @var User $user */
                $user = Auth::user();
                $user->load('role');

                if ($user->role->is_admin !== IsAdmin::True || $user->status !== UserStatus::Active) {
                    Auth::logout();
                    return back()
                        ->withErrors('حساب شما دسترسی مدیریت ندارد یا غیرفعال است.')
                        ->withInput($request->only('username'));
                }

                $request->session()->regenerate();

                return redirect()
                    ->intended(route('admin.dashboard'))
                    ->with('success', 'خوش آمدید، ' . $user->full_name);
            }

            return back()
                ->withErrors('نام کاربری یا رمز عبور اشتباه است.')
                ->withInput($request->only('username'));
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ورود رخ داد!')
                ->withInput($request->only('username'));
        }
    }

    /**
     * خروج مدیر از پنل مدیریت
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.admin.login');
    }
}
