<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Games;
use App\Models\Items;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;

class ItemController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $items = Items::orderBy('id', 'DESC')->paginate(30);
        return view('items.index', compact('items'))->with('i', ($request->input('page', 1) - 1) * 30);
    }

    public function create(Request $request)
    {
        $games = Games::where('status', '=', 1)->get();
        return view('items.create', compact('games'));
    }

    public function update(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make(request()->all(), [
            'itemcode'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {

            $user = Items::where('id', $input['itemid'])->first();

            $user->update([
                'item_code' => $input['itemcode'],
                'item_name' => $input['itemname'],
                'gender' =>  $input['gender'],
                'status' => $input['status'],
            ]);

            Toastr::info("Profile has been successfully updated");
            return back();
        }
    }

    public function save(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make(request()->all(), [
            'itemcode'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {


            $input['item_code'] = $input['itemcode'];
            $input['item_name'] = $input['itemname'];
            $input['game_id'] = $input['game'];
            $input['gender'] =  $input['gender'];
            $input['status'] = $input['status'];

            $items = Items::create($input);
            Toastr::info("Profile has been successfully updated");
            return back();
        }
    }

    public function edit($id)
    {
        $items = Items::orderBy('id', 'DESC')->where('id', $id)->first();
        $games = Games::where('status', '=', 1)->get();

        return view('items.edit', ['items' => $items, 'games' => $games]);
    }
}
