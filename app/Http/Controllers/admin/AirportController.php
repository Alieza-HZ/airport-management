<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Airport\StoreAirportRequest;
use App\Http\Requests\admin\Airport\UpdateAirportRequest;
use App\Models\Airport;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * کنترلر مدیریت فرودگاه‌ها در پنل مدیریت
 */
class AirportController extends Controller
{
    /**
     * نمایش لیست فرودگاه‌ها همراه با جستجو
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $airports = Airport::query()
            ->with(['creator'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('iata_code', 'like', "%{$search}%")
                        ->orWhere('name', 'like', "%{$search}%")
                        ->orWhere('city', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.airport.index', compact('airports', 'search'));
    }

    /**
     * نمایش فرم ایجاد فرودگاه جدید
     *
     * @return View
     */
    public function create(): View
    {
        return view('admin.airport.create');
    }

    /**
     * ذخیره فرودگاه جدید در دیتابیس
     *
     * @param StoreAirportRequest $request
     * @return RedirectResponse
     */
    public function store(StoreAirportRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['created_by'] = auth()->id();
            $data['updated_by'] = auth()->id();

            Airport::query()->create($data);

            return redirect()
                ->route('admin.airports.index')
                ->with('success', 'فرودگاه جدید با موفقیت ثبت شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ثبت فرودگاه رخ داد!')
                ->withInput();
        }
    }

    /**
     * نمایش فرم ویرایش فرودگاه
     *
     * @param Airport $airport
     * @return View
     */
    public function edit(Airport $airport): View
    {
        return view('admin.airport.edit', compact('airport'));
    }

    /**
     * بروزرسانی اطلاعات فرودگاه
     *
     * @param UpdateAirportRequest $request
     * @param Airport $airport
     * @return RedirectResponse
     */
    public function update(UpdateAirportRequest $request, Airport $airport): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['updated_by'] = auth()->id();

            $airport->update($data);

            return redirect()
                ->route('admin.airports.index')
                ->with('success', 'اطلاعات فرودگاه با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ویرایش فرودگاه رخ داد!')
                ->withInput();
        }
    }

    /**
     * حذف نرم فرودگاه در صورت نداشتن پرواز ثبت‌شده
     *
     * @param Airport $airport
     * @return RedirectResponse
     */
    public function destroy(Airport $airport): RedirectResponse
    {
        try {
            $hasFlights = $airport->originFlights()->exists() || $airport->destinationFlights()->exists();

            if ($hasFlights) {
                return back()->withErrors('برای این فرودگاه پرواز ثبت شده است و امکان حذف آن وجود ندارد.');
            }

            $airport->delete();

            return redirect()
                ->route('admin.airports.index')
                ->with('success', 'فرودگاه با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()->withErrors('خطایی هنگام حذف فرودگاه رخ داد!');
        }
    }
    /**
     * نمایش جزئیات کامل فرودگاه و پروازهای مرتبط
     *
     * @param Airport $airport
     * @return View
     */
    public function show(Airport $airport): View
    {
        $airport->load(['creator', 'updater'])
            ->loadCount(['originFlights', 'destinationFlights']);

        return view('admin.airport.show', compact('airport'));
    }
}
