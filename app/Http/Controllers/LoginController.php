<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\ItemBundling;
use App\Models\UserRedeem;
use App\Models\Events;
use App\Models\GachaSettings;
use App\Models\Items;
use App\Models\ItemVouchers;
use Exception;
use Illuminate\Http\Request;
use GuzzleHttp;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;


class LoginController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //$enabled = GachaSettings::select('value')->where('key', '=', 'gacha_enabled')->first();
        $enabled = DB::table('mgx_settings')->where('key', 'gacha_enabled')->first();
        
        if($enabled->value){
            if (Session::get('userid')) {
                return redirect('/home');
            } else {
                
                return view('frontend.login');
            }
        } else {
            return view('frontend.comingsoon');
        }
        
    }

    public function logout()
    {
        Session::forget('userid');
        return view('frontend.login');
    }

    protected function loginmembers(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'megaxusid' => 'required',
            'password' => 'required',

        ], [
            'megaxusid.required' => ' Username field is required.',
            'password.required' => ' Password field is required.',
        ]);

        if ($validator->fails()) {
            return redirect('login')
                ->withErrors($validator)
                ->withInput();
        } else {
            $err = false;
            $errMsg = '';

            $input = Input::only('megaxusid', 'password');

            $name = $input['megaxusid'];
            $password = $input['password'];

            //GuzzleHttp\Client
            $client = new \GuzzleHttp\Client();
            $result = $client->request(
                'GET',
                'https://member.megaxus.com/home/api/appLogin.php',
                [
                    'query' => [
                        'act' => 'loginUser',
                        'userID' => $name,
                        'passwd' => $password
                    ]
                ]
            );

           

            $data = json_decode($result->getBody(), true);
            
            //dd($data);
            
            
            if ($data['mgxdata'][0]['status']  == "OK") {
                
                $res  = $client->get('https://member.megaxus.com/home/api/get_au_userinfo.php?token=wakwaw&dimana=dijonggol&id=' . $data['mgxdata'][0]['username']);
                $memberdata = json_decode($res->getBody(), true);
                
                foreach ($data['mgxdata'] as $data) {
                    # code...
                    $status = $data['status'];
                    $email = $data['email'];
                    $userid = $data['username'];
                    $realname = $data['user_realname'];
                    $usersn = $memberdata['UserSN'];
                }
                $status = "OK";

             

                if ($status != 'OK') {
                    $request->session()->flash('message.level', 'danger');
                    $request->session()->flash('message.content', 'Error!');
                    return back()->with('success', 'Item created successfully!');
                } else {

                   
                    Session::put('userid', $userid);
                    Session::put('username', $realname);
                    Session::put('usersn', $usersn);
                    Session::save();

                    return redirect('/home');
                }
            } elseif ($data['mgxdata'][0]['status']  == "Banned") {

                return redirect()
                ->back()->withErrors(['MegaxusID di banned karena melakukan pelanggaran']);
            } elseif ($data['mgxdata'][0]['status']  == "Failed") {

                return redirect()
                ->back()->withErrors(['MegaxusID / password yang anda masukkan salah']);
            }

        }
        
    }


    public function home()
    {
        $this->checkpoin();

        $events = Events::select('*')->where('mgx_events.status', '=', 1)->first();

     
        return view('frontend.home',  ['events' => $events] );
    }

}
