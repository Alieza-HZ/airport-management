<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Airline\StoreAirlineRequest;
use App\Http\Requests\admin\Airline\UpdateAirlineRequest;
use App\Models\Airline;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

/**
 * کنترلر مدیریت ایرلاین‌ها در پنل مدیریت
 */
class AirlineController extends Controller
{
    /**
     * نمایش لیست ایرلاین‌ها همراه با جستجو و تعداد ناوگان
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $airlines = Airline::query()
            ->with(['creator'])
            ->withCount(['airplanes'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.airline.index', compact('airlines', 'search'));
    }

    /**
     * نمایش فرم ایجاد ایرلاین جدید
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.airline.create');
    }

    /**
     * ذخیره ایرلاین جدید همراه با آپلود لوگو در دیسک public
     *
     * @param StoreAirlineRequest $request
     * @return RedirectResponse
     */
    public function store(StoreAirlineRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('logo_file')) {
                $data['logo_file'] = $request->file('logo_file')->store('airlines', 'public');
            }

            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            Airline::query()->create($data);

            return redirect()
                ->route('admin.airlines.index')
                ->with('success', 'ایرلاین جدید با موفقیت ثبت شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ثبت ایرلاین رخ داد!')
                ->withInput();
        }
    }

    /**
     * نمایش فرم ویرایش ایرلاین
     *
     * @param Airline $airline
     * @return View
     */
    public function edit(Airline $airline): View
    {
        return view('admin.airline.edit', compact('airline'));
    }

    /**
     * بروزرسانی اطلاعات ایرلاین و جایگزینی فایل لوگو در صورت آپلود جدید
     *
     * @param UpdateAirlineRequest $request
     * @param Airline $airline
     * @return RedirectResponse
     */
    public function update(UpdateAirlineRequest $request, Airline $airline): RedirectResponse
    {
        try {
            $data = $request->validated();

            if ($request->hasFile('logo_file')) {
                if ($airline->logo_file && Storage::disk('public')->exists($airline->logo_file)) {
                    Storage::disk('public')->delete($airline->logo_file);
                }
                $data['logo_file'] = $request->file('logo_file')->store('airlines', 'public');
            }

            $data['updated_by'] = auth()->id();

            $airline->update($data);

            return redirect()
                ->route('admin.airlines.index')
                ->with('success', 'اطلاعات ایرلاین با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ویرایش ایرلاین رخ داد!')
                ->withInput();
        }
    }

    /**
     * حذف نرم ایرلاین در صورت نداشتن هواپیما یا پرواز وابسته
     *
     * @param Airline $airline
     * @return RedirectResponse
     */
    public function destroy(Airline $airline): RedirectResponse
    {
        try {
            if ($airline->airplanes()->exists() || $airline->flights()->exists()) {
                return back()->withErrors('این ایرلاین دارای هواپیما یا پرواز ثبت‌شده است و امکان حذف آن وجود ندارد.');
            }

            if ($airline->logo_file && Storage::disk('public')->exists($airline->logo_file)) {
                Storage::disk('public')->delete($airline->logo_file);
            }

            $airline->delete();

            return redirect()
                ->route('admin.airlines.index')
                ->with('success', 'ایرلاین با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()->withErrors('خطایی هنگام حذف ایرلاین رخ داد!');
        }
    }
    /**
     * نمایش جزئیات کامل ایرلاین و لیست هواپیماهای آن
     *
     * @param Airline $airline
     * @return View
     */
    public function show(Airline $airline): View
    {
        $airline->load(['creator', 'updater', 'airplanes'])
            ->loadCount(['flights']);

        return view('admin.airline.show', compact('airline'));
    }
}
