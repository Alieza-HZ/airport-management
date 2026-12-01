<?php

namespace App\Http\Controllers\admin;

use App\Enums\FlightStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Flight\StoreFlightRequest;
use App\Http\Requests\admin\Flight\UpdateFlightRequest;
use App\Models\Airline;
use App\Models\Airplane;
use App\Models\Airport;
use App\Models\Flight;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * کنترلر مدیریت پروازها در پنل مدیریت
 */
class FlightController extends Controller
{
    /**
     * نمایش لیست پروازها همراه با فیلتر جستجو و وضعیت
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $flights = Flight::query()
            ->with(['airline', 'airplane', 'originAirport', 'destinationAirport'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('flight_number', 'like', "%{$search}%")
                        ->orWhereHas('originAirport', fn ($sub) => $sub->where('city', 'like', "%{$search}%")->orWhere('iata_code', 'like', "%{$search}%"))
                        ->orWhereHas('destinationAirport', fn ($sub) => $sub->where('city', 'like', "%{$search}%")->orWhere('iata_code', 'like', "%{$search}%"));
                });
            })
            ->when($status !== null && $status !== '', function ($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest('departure_time')
            ->paginate(10)
            ->withQueryString();

        $statuses = FlightStatus::cases();

        return view('admin.flight.index', compact('flights', 'search', 'status', 'statuses'));
    }

    /**
     * نمایش فرم تعریف پرواز جدید
     *
     * @return View
     */
    public function create(): View
    {
        $airlines = Airline::query()->with('airplanes')->orderBy('name')->get();
        $airports = Airport::query()->orderBy('city')->get();
        $statuses = FlightStatus::cases();

        return view('admin.flight.create', compact('airlines', 'airports', 'statuses'));
    }

    /**
     * ذخیره پرواز جدید و تنظیم ظرفیت باقی‌مانده برابر ظرفیت کل هواپیما
     *
     * @param StoreFlightRequest $request
     * @return RedirectResponse
     */
    public function store(StoreFlightRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            /** @var Airplane $airplane */
            $airplane = Airplane::query()->findOrFail($data['airplane_id']);

            Flight::query()->create([
                'flight_number' => $data['flight_number'],
                'airline_id' => $data['airline_id'],
                'airplane_id' => $airplane->id,
                'origin_airport_id' => $data['origin_airport_id'],
                'destination_airport_id' => $data['destination_airport_id'],
                'departure_time' => $data['departure_time'],
                'arrival_time' => $data['arrival_time'],
                'base_price' => $data['base_price'],
                'remaining_seats' => $airplane->total_seats,
                'status' => $data['status'],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.flights.index')
                ->with('success', 'پرواز جدید با موفقیت برنامه‌ریزی و ثبت شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ثبت پرواز رخ داد!')
                ->withInput();
        }
    }

    /**
     * نمایش جزئیات کامل پرواز و لیست رزروهای انجام‌شده
     *
     * @param Flight $flight
     * @return View
     */
    public function show(Flight $flight): View
    {
        $flight->load([
            'airline',
            'airplane',
            'originAirport',
            'destinationAirport',
            'creator',
            'updater',
            'bookings.user',
        ]);

        return view('admin.flight.show', compact('flight'));
    }

    /**
     * نمایش فرم ویرایش پرواز
     *
     * @param Flight $flight
     * @return View
     */
    public function edit(Flight $flight): View
    {
        $airlines = Airline::query()->with('airplanes')->orderBy('name')->get();
        $airports = Airport::query()->orderBy('city')->get();
        $statuses = FlightStatus::cases();

        return view('admin.flight.edit', compact('flight', 'airlines', 'airports', 'statuses'));
    }

    /**
     * بروزرسانی اطلاعات پرواز
     *
     * @param UpdateFlightRequest $request
     * @param Flight $flight
     * @return RedirectResponse
     */
    public function update(UpdateFlightRequest $request, Flight $flight): RedirectResponse
    {
        try {
            $data = $request->validated();

            // در صورتی که رزروی ثبت نشده و هواپیما تغییر کرده، ظرفیت باقی‌مانده با هواپیمای جدید هماهنگ شود
            if ((int) $flight->airplane_id !== (int) $data['airplane_id'] && !$flight->bookings()->exists()) {
                /** @var Airplane $newAirplane */
                $newAirplane = Airplane::query()->findOrFail($data['airplane_id']);
                $data['remaining_seats'] = $newAirplane->total_seats;
            }

            $data['updated_by'] = auth()->id();

            $flight->update($data);

            return redirect()
                ->route('admin.flights.index')
                ->with('success', 'اطلاعات پرواز با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ویرایش پرواز رخ داد!')
                ->withInput();
        }
    }

    /**
     * حذف نرم پرواز در صورت نداشتن رزرو ثبت‌شده
     *
     * @param Flight $flight
     * @return RedirectResponse
     */
    public function destroy(Flight $flight): RedirectResponse
    {
        try {
            if ($flight->bookings()->exists()) {
                return back()->withErrors('برای این پرواز رزرو ثبت شده است و امکان حذف آن وجود ندارد (می‌توانید وضعیت را به لغو شده تغییر دهید).');
            }

            $flight->delete();

            return redirect()
                ->route('admin.flights.index')
                ->with('success', 'پرواز با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()->withErrors('خطایی هنگام حذف پرواز رخ داد!');
        }
    }
}
