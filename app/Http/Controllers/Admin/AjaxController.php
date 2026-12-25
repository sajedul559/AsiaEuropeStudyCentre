<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use App\Models\Campaign;
use App\Models\Promotion;
use App\Models\VehicleType;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Utils\GlobalConstant;
use App\Http\Controllers\Controller;
use App\Models\InCarAdvertisement;

class AjaxController extends Controller
{
    public function getAdertisorPromotions(Request $request)
    {
        if ($request->ajax()) {
            $promossions = Promotion::query();

            $promossions->where('advertiser_id', auth()->user()->id);
            $promossions->when(isset($request->search) && !is_null($request->search), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%')->orWhere('description', 'like', '%' . $request->search . '%');
            })
                ->when(isset($request->orderBy) && !is_null($request->orderBy), function ($query) use ($request) {
                    if ($request->orderBy == 'desc') {
                        $query->orderBy('id', 'desc');
                    } elseif ($request->orderBy == 'asc') {
                        $query->orderBy('id', 'asc');
                    } elseif ($request->orderBy == 'name_asc') {
                        $query->orderBy('name', 'asc');
                    } elseif ($request->orderBy == 'name_dasc') {
                        $query->orderBy('name', 'desc');
                    }
                });
            $promossions = $promossions->paginate(!is_null($request->parPage) && isset($request->parPage) ? $request->parPage : 10);

            return response()->json($promossions);
        }
    }
    public function getTemplate($template_name)
    {
        // dd($template_name);
        return view('admin.templates.' . $template_name);
    }

    public function getAdertisorWiseCampaigns(Request $request)
    {
        if ($request->ajax()) {
            $datas = Campaign::query()->with(['vehicleType.vehicleTypeLists']);

            $datas->where('advertiser_id', auth()->user()->id);
            $datas->when(isset($request->search) && !is_null($request->search), function ($query) use ($request) {
                $query->where('name', 'like', '%' . $request->search . '%');
            })
                ->when(isset($request->orderBy) && !is_null($request->orderBy), function ($query) use ($request) {
                    if ($request->orderBy == 'desc') {
                        $query->orderBy('id', 'desc');
                    } elseif ($request->orderBy == 'asc') {
                        $query->orderBy('id', 'asc');
                    } elseif ($request->orderBy == 'name_asc') {
                        $query->orderBy('name', 'asc');
                    } elseif ($request->orderBy == 'name_dasc') {
                        $query->orderBy('name', 'desc');
                    }
                });
            $datas = $datas->paginate(!is_null($request->parPage) && isset($request->parPage) ? $request->parPage : 10);

            return response()->json($datas);
        }
    }

    public function getAdvertisers()
    {
        $advs = User::query()->where('user_type', USER_TYPE_ADVERTISER)->where('status', ACTIVE)->get();

        return response()->json($advs);
    }

    public function getVehicleType()
    {
        $vehicleTypes = VehicleType::query()->with(['vehicleTypeLists'])->get();

        return response()->json($vehicleTypes);
    }

    public function getPaymentType()
    {
        $payment_types = collect(GlobalConstant::CAMPAINGS_PAYMENT_TYPES)->toArray();

        return response()->json($payment_types);
    }
    public function PaymentType(Request $request)
    {
        $type = $request->type;
        $payment_type = Str::ucfirst($type);
        if ($type == 'campaign') {
            $datas = Campaign::query()->get();
        }
        if ($type == 'promotion') {
            $datas = Promotion::query()->get();
        }
        if ($type == 'in_car') {
            $datas = InCarAdvertisement::query()->get();
        }
        if ($datas) {
            $view = view('admin.includes.payment.payment', compact('datas', 'payment_type'))->render();
            return response()->json(['html' => $view]);
        }
    }
}
