<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\admin\Airplane\StoreAirplaneRequest;
use App\Http\Requests\admin\Airplane\UpdateAirplaneRequest;
use App\Models\Airline;
use App\Models\Airplane;
use Exception;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

/**
 * کنترلر مدیریت ناوگان هواپیماها در پنل مدیریت
 */
class AirplaneController extends Controller
{
    /**
     * نمایش لیست هواپیماها همراه با ایرلاین مالک و جستجو
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $airplanes = Airplane::query()
            ->with(['airline', 'creator'])
            ->withCount(['flights'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('model', 'like', "%{$search}%")
                        ->orWhereHas('airline', function ($sub) use ($search) {
                            $sub->where('name', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.airplane.index', compact('airplanes', 'search'));
    }

    /**
     * نمایش فرم افزودن هواپیمای جدید
     *
     * @return View
     */
    public function create(): View
    {
        $airlines = Airline::query()->orderBy('name')->get();

        return view('admin.airplane.create', compact('airlines'));
    }

    /**
     * ذخیره هواپیمای جدید از طریق رابطه ایرلاین
     *
     * @param StoreAirplaneRequest $request
     * @return RedirectResponse
     */
    public function store(StoreAirplaneRequest $request): RedirectResponse
    {
        try {
            $data = $request->validated();

            /** @var Airline $airline */
            $airline = Airline::query()->findOrFail($data['airline_id']);

            $airline->airplanes()->create([
                'model' => $data['model'],
                'total_seats' => $data['total_seats'],
                'created_by' => auth()->id(),
                'updated_by' => auth()->id(),
            ]);

            return redirect()
                ->route('admin.airplanes.index')
                ->with('success', 'هواپیمای جدید با موفقیت ثبت شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ثبت هواپیما رخ داد!')
                ->withInput();
        }
    }

    /**
     * نمایش جزئیات هواپیما و تاریخچه پروازهای آن
     *
     * @param Airplane $airplane
     * @return View
     */
    public function show(Airplane $airplane): View
    {
        $airplane->load([
            'airline',
            'creator',
            'updater',
            'flights' => fn ($q) => $q->with(['originAirport', 'destinationAirport'])->latest('departure_time')->take(10),
        ]);

        return view('admin.airplane.show', compact('airplane'));
    }

    /**
     * نمایش فرم ویرایش هواپیما
     *
     * @param Airplane $airplane
     * @return View
     */
    public function edit(Airplane $airplane): View
    {
        $airlines = Airline::query()->orderBy('name')->get();

        return view('admin.airplane.edit', compact('airplane', 'airlines'));
    }

    /**
     * بروزرسانی اطلاعات هواپیما
     *
     * @param UpdateAirplaneRequest $request
     * @param Airplane $airplane
     * @return RedirectResponse
     */
    public function update(UpdateAirplaneRequest $request, Airplane $airplane): RedirectResponse
    {
        try {
            $data = $request->validated();
            $data['updated_by'] = auth()->id();

            $airplane->update($data);

            return redirect()
                ->route('admin.airplanes.index')
                ->with('success', 'اطلاعات هواپیما با موفقیت ویرایش شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()
                ->withErrors('خطایی هنگام ویرایش هواپیما رخ داد!')
                ->withInput();
        }
    }

    /**
     * حذف نرم هواپیما در صورت نداشتن پرواز ثبت‌شده
     *
     * @param Airplane $airplane
     * @return RedirectResponse
     */
    public function destroy(Airplane $airplane): RedirectResponse
    {
        try {
            if ($airplane->flights()->exists()) {
                return back()->withErrors('برای این هواپیما پرواز ثبت شده است و امکان حذف آن وجود ندارد.');
            }

            $airplane->delete();

            return redirect()
                ->route('admin.airplanes.index')
                ->with('success', 'هواپیما با موفقیت حذف شد.');
        } catch (Exception $exception) {
            Log::error($exception->getMessage());

            return back()->withErrors('خطایی هنگام حذف هواپیما رخ داد!');
        }
    }
}
