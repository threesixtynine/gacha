<?php

namespace App\Http\Controllers\Tools;

use App\Models\ItemBundling;
use App\Models\Items;
use App\User;
use Illuminate\Http\Request;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use DB;
use Illuminate\Support\Facades\Validator;
use App\Http\Controllers\Controller;
use App\Models\Events;

class VoucherController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $vouchers = ItemBundling::select('events.event_id', 'events.event_name', 'item_bundlings.voucher_code', 'item_bundlings.notes', 'item_bundlings.status')
            ->join('events', 'events.event_id', '=', 'item_bundlings.event_id')
            ->orderBy('id', 'DESC')->paginate(30);

        return view('voucher.index', compact('vouchers'))->with('i', ($request->input('page', 1) - 1) * 30);
    }



    public function search(Request $request)
    {

        $search = $request->vouchercode;

        $vouchers = ItemBundling::where('voucher_code', $search)
            ->orWhere('voucher_code', 'like', '%' . $search . '%')->paginate(30);

        return view('voucher.index', compact('vouchers'))->with('i', ($request->input('page', 1) - 1) * 30);
    }


    public function create(Request $request)
    {

        $events = Events::where('status', '=', 1)->get();
        return view('voucher.create', compact('events'));
    }


    protected function generatevoucher(Request $request)
    {

        $input = $request->all();

        $validator = Validator::make(request()->all(), [
            'prefix'  => 'required|max:30',
            'ddevent'  => 'required',
            'notes'  => 'required',
            'numbervoucher'  => 'required',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {


            DB::beginTransaction();
            try {
                for ($i = 0; $i < (int) $input['numbervoucher']; $i++) {

                    $input['prefix'] = $input['prefix'];
                    $input['event_id'] = $input['ddevent'];
                    $vouchercode = strtoupper($input['prefix'] . Str::random(10));
                    $input['voucher_code'] = trim($vouchercode);
                    $input['status'] = 1;
                    $input['notes'] = $input['notes'];
                    $itembundling = ItemBundling::create($input);
                }
            } catch (\Exception $e) {
                DB::rollback();
            }

            return redirect('admin/voucher');
        }
    }
}
