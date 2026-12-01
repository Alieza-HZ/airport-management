<?php

namespace App\Http\Middleware;

use App\Enums\IsAdmin;
use App\Enums\UserStatus;
use App\Models\User;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * میدل‌ور بررسی دسترسی مدیر به پنل مدیریت
 */
class EnsureUserIsAdmin
{
    /**
     * بررسی لاگین بودن کاربر، فعال بودن حساب و داشتن نقش ادمین
     *
     * @param Request $request
     * @param Closure $next
     * @return Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('auth.admin.login');
        }

        /** @var User $user */
        $user = Auth::user();
        $user->loadMissing('role');

        if ($user->status !== UserStatus::Active || $user->role->is_admin !== IsAdmin::True) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()
                ->route('auth.admin.login')
                ->withErrors('شما مجوز دسترسی به پنل مدیریت را ندارید یا حساب شما غیرفعال است.');
        }

        return $next($request);
    }
}
