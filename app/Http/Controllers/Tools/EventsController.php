<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Events;
use App\Models\Games;
use App\Models\Items;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;

class EventsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $events = Events::select('*')
            ->join('games', 'games.game_id', '=', 'events.game_id')
            ->orderBy('event_id', 'DESC')->paginate(10);
        return view('events.index', compact('events'))->with('i', ($request->input('page', 1) - 1) * 10);
    }

    public function create(Request $request)
    {
        $games = Games::where('status', '=', 1)->get();
        return view('events.create', compact('games'));
    }

    public function update(Request $request)
    {
        $input = $request->all();


        $validator = Validator::make(request()->all(), [
            'games'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {

            $events = Events::where('event_id', $input['eventid'])->first();

            $events->update([
                'event_name' => $input['eventname'],
                'game_id' => $input['games'],
                'item_female' => $input['itemfemale'],
                'item_male' => $input['itemmale'],
                'period' => $input['period'],
                'status' => $input['status'],
            ]);

            Toastr::info("Data has been successfully updated");
            return back();
        }
    }

    public function save(Request $request)
    {
        $input = $request->all();

        $validator = Validator::make(request()->all(), [
            'games'  => 'required|max:30',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->back()
                ->withErrors($validator->errors());
        } else {


            $input['event_name'] = $input['eventname'];
            $input['game_id'] = $input['games'];
            $input['item_female'] = $input['itemfemale'];
            $input['item_male'] = $input['itemmale'];
            $input['period'] = $input['period'];
            $input['status'] = $input['status'];

            $event = Events::create($input);
            Toastr::info("Data has been successfully");
            return back();
        }
    }

    public function edit($id)
    {

        $events = Events::select('*')
            ->join('games', 'games.game_id', '=', 'events.game_id')
            ->where('event_id', $id)->first();
        $games = Games::where('status', '=', 1)->get();

        return view('events.edit', ['events' => $events, 'games' => $games]);
    }
}
