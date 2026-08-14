<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Http\Request;

use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\UserRedeem;

class UserRedeemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $items = UserRedeem::orderBy('id', 'DESC')->paginate(30);
        return view('userredeem.index', compact('items'))->with('i', ($request->input('page', 1) - 1) * 30);
    }
    public function search(Request $request)
    {

        $search = $request->vouchercode;

        $items = UserRedeem::where('voucher_code', $search)
            ->orWhere('voucher_code', 'like', '%' . $search . '%')->paginate(30);

        return view('userredeem.index', compact('items'))->with('i', ($request->input('page', 1) - 1) * 30);
    }
}
