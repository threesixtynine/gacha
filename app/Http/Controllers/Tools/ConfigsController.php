<?php

namespace App\Http\Controllers\Tools;

use Illuminate\Http\Request;
use App\Http\Requests;
use App\Http\Controllers\Controller;
use App\Models\Configs;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;

class ConfigsController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {

        return view('configs.create');
    }
    public function store(Request $request)
    {


        $this->validate($request, [
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);


        $imageName = time() . '.' . $request->image->getClientOriginalExtension();
        $request->image->move(public_path('img/upload'), $imageName);


        DB::table('configs')->delete();

        $input['image_url'] = $imageName;
        $input['status'] = 1;
        $configs = Configs::create($input);


        Toastr::info("Data has been successfully updated");
        return back();



        // $input = $request->all();

        // $this->validate($request, [

        //     'file' => 'required',
        //     'file.*' => 'mimes:jpg,jpeg,png'

        // ]);
        // if (!Storage::disk('public_uploads')->put($path, $file_content)) {
        //     return false;
        // }

        // $img = $request->file('file');
        // $extension = $img->getClientOriginalName();
        // dd($extension);

        // dd("test");
        // $input['image_url'] = $file;
        // $configs = Configs::create($input);
    }
}
