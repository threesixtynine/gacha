<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Games;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;

class GamesController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $games = Games::orderBy('game_id', 'DESC')->paginate(10);
        return view('games.index', compact('games'))->with('i', ($request->input('page', 1) - 1) * 10);
    }

    public function create(Request $request)
    {

        return view('games.create');
    }

    public function update(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make(request()->all(), [
            'gamename'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {

            $games = Games::where('game_id', $input['gameid'])->first();

            $games->update([
                'game_name' => $input['gamename'],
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
            'gamename'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {


            $input['game_name'] = $input['gamename'];
            $input['status'] = $input['status'];

            $games = Games::create($input);
            Toastr::info("Profile has been successfully updated");
            return back();
        }
    }

    public function edit($id)
    {
        $games = Games::orderBy('game_id', 'DESC')->where('game_id', $id)->first();
        return view('games.edit', ['games' => $games]);
    }
}
