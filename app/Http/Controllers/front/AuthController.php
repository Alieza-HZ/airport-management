<?php

namespace App\Http\Controllers\front;

use App\Enums\IsAdmin;
use App\Enums\UserStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\front\Auth\UserLoginRequest;
use App\Http\Requests\front\Auth\UserRegisterRequest;
use App\Models\Role;
use App\Models\User;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

/**
 * کنترلر ورود، ثبت‌نام و خروج مسافران در بخش کاربری
 */
class AuthController extends Controller
{
    /**
     * نمایش فرم ورود مسافر
     *
     * @return View|RedirectResponse
     */
    public function loginForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('user.bookings.index');
        }

        return view('front.auth.login');
    }

    /**
     * پردازش ورود مسافر
     *
     * @param UserLoginRequest $request
     * @return RedirectResponse
     */
    public function login(UserLoginRequest $request): RedirectResponse
    {
        try {
            $credentials = $request->only('username', 'password');
            $remember = $request->boolean('remember');

            if (Auth::attempt($credentials, $remember)) {
                /** @var User $user */
                $user = Auth::user();

                if ($user->status !== UserStatus::Active) {
                    Auth::logout();
                    return back()
                        ->withErrors('حساب کاربری شما غیرفعال یا مسدود شده است.')
                        ->withInput($request->only('username'));
                }

                $request->session()->regenerate();

                return redirect()
                    ->intended(route('front.index'))
                    ->with('success', 'ورود با موفقیت انجام شد.');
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
     * نمایش فرم ثبت‌نام مسافر
     *
     * @return View|RedirectResponse
     */
    public function registerForm(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('user.bookings.index');
        }

        return view('front.auth.register');
    }

    /**
     * ثبت‌نام مسافر جدید با نقش پیش‌فرض مشتری
     *
     * @param UserRegisterRequest $request
     * @return RedirectResponse
     */
    public function register(UserRegisterRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            $customerRole = Role::query()->firstOrCreate(
                ['code' => 'customer'],
                ['name' => 'مسافر', 'is_admin' => IsAdmin::False]
            );

            $user = $customerRole->users()->create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'national_code' => $data['national_code'],
                'mobile' => $data['mobile'],
                'username' => $data['username'],
                'email' => $data['email'] ?? null,
                'password' => Hash::make($data['password']),
                'status' => UserStatus::Active,
            ]);

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()
                ->route('front.index')
                ->with('success', 'ثبت‌نام شما با موفقیت انجام شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ثبت‌نام رخ داد!')
                ->withInput();
        }
    }

    /**
     * خروج مسافر از حساب کاربری
     *
     * @param Request $request
     * @return RedirectResponse
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('front.index');
    }
}
