<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\UserRedeem;
use App\Models\GachaEvents;
use App\Models\GachaItems;
use App\Models\VGachaItemEvents;
use App\Models\VGachaEvents;
use App\Models\VGachaItemGroup;
use App\Models\GachaVoucherTransactions;
use App\Models\VGachaItemVouchers;
use App\Models\VGachaItemPrizes;


use Exception;
use Illuminate\Http\Request;
use GuzzleHttp;
use Illuminate\Support\Facades\Session;
use Carbon\Carbon;
use Illuminate\Support\Facades\Validator;
use Kamaln7\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Input;
use Gatcha;
use Excel;


class GachaController extends Controller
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

        $enabled = DB::table('mgx_settings')->where('key', 'gacha_enabled')->first();
        
        if($enabled->value){
            if (!Session::has('userid')) {
                return redirect('/');
            } 

        } else {
            Session::flush();
            return redirect('/');
        }

        

        $data = $this->checkpoin();

        if ($data['mgxdata'][0]['status']  == "Success") {
            $status = $data['mgxdata'][0]['status'];
            $point_gained = $data['mgxdata'][0]['point_gained'];
            $point_spent = $data['mgxdata'][0]['point_spent'];
            $point_remaining = $data['mgxdata'][0]['point_remaining'];
        } else {
            $point_gained = 0;
            $point_spent = 0;
            $point_remaining = 0;
        }

        //$events = VEvents::select('*')->where('event_status', '=', 1)->first();

        $events = DB::table('mgx_gacha_events')->where('status', '=', 1)->orderBy('end_period', 'desc')->first();
        // $item_remaining = [];
        // if ($events) {
        //     $item_remaining = VGachaItemEvents::select(DB::raw('SUM(item_count) as items'))->where('event_id', '=', $events->id)->where('event_status', '=', 1)->groupBy('event_id')->get();
        // }
        // if (count($item_remaining)) {
        //     $r = $item_remaining[0]['items'];
        // } else {
        //     $r = 0;
        // }

        if ($events) {

            
        }else{
            $point_gained = 0;
            $point_spent = 0;
            $point_remaining = 0;
        }
        //dd($item_remaining[0]['items']);
        //$items = VItemEvents::select('*')->where('event_id', '=', $events->id)->where('event_status', '=', 1)->get();
        //return view('frontend.home',  ['events' => $events, 'userid' => Session::get('userid'), 'points' => $point_remaining, 'item_remaining' => $r]);
        return view('frontend.home',  ['events' => $events, 'userid' => Session::get('userid'), 'points' => $point_remaining]);
        //} else {
        //    return view('frontend.home',  ['userid' => Session::get('userid'), 'points' => $point_remaining]);
        //}




    }


    protected function checkpoin()
    {
        $err = false;
        $errMsg = '';

        //GuzzleHttp\Client
        $client = new \GuzzleHttp\Client();
        $result = $client->request(
            'POST',
            'https://member.megaxus.com/api/gacha_points.php',
            [
                'query' => [
                    'act' => 'get',
                    'usersn' => Session::get('usersn')
                ]
            ]
        );

        
        $data = json_decode($result->getBody(), true);
        //dd($data);
        return $data;
    }

    protected function updatepoin($pointspent)
    {
        $err = false;
        $errMsg = '';

        //GuzzleHttp\Client
        $client = new \GuzzleHttp\Client();
        $result = $client->request(
            'POST',
            'https://member.megaxus.com/api/gacha_points.php',
            [
                'query' => [
                    'act' => 'post',
                    'usersn' => Session::get('usersn'),
                    'pointsspent' => $pointspent,
                ]
            ]
        );


        $data = json_decode($result->getBody(), true);

        return $data;
    }


    function showprizes()
    {
        $prizeslist = VGachaItemPrizes::select('item_name', 'item_image_url', 'item_count', 'type')->get();

        $returnHTML = view('frontend.modalprizes')->with('prizeslist', $prizeslist)->render();
        return response()->json(array('status' => 1, 'html' => $returnHTML));

        // return response()->json([
        //     'status' => 1,
        //     'data' => json_encode($prizeslist),
        //   ]);
    }

    function spin(Request $request)
    {
        
        try {

            //API check point to server
            $point = $this->checkpoin();
            
            if ($point['mgxdata'][0]['status']  == "Success") {
                $status = $point['mgxdata'][0]['status'];
                $point_gained = $point['mgxdata'][0]['point_gained'];
                $point_spent = $point['mgxdata'][0]['point_spent'];
                $point_remaining = $point['mgxdata'][0]['point_remaining'];
            } else {
                $point_gained = 0;
                $point_spent = 0;
                $point_remaining = 0;
            }

            if ($point_remaining < 10) {
                $returnHTML = view('frontend.modalnopoint')->render();
                return response()->json(array('status' => 0, 'html' => $returnHTML));
            }

            $recaptcha_url = 'https://www.google.com/recaptcha/api/siteverify';
            $recaptcha_secret = '6LfC94YlAAAAAAz-9wKXJbFwR3W1RwOCmSx2zKqg'; // Insert your secret key here
            $recaptcha_response = $request->input('recaptcha_response');
            
            
            // Make and decode POST request
            $recaptcha = file_get_contents($recaptcha_url . '?secret=' . $recaptcha_secret . '&response=' . $recaptcha_response);
            $recaptcha = json_decode($recaptcha);
        
            // Take action based on the score returned
            if ($recaptcha->success == true && $recaptcha->score >= 0.5 && $recaptcha->action == 'spin') {
                // This is a human. Insert the message into database OR send a mail
                
                //API update point to server
                $poinupdate = $this->updatepoin(10);
               
                do {
                    $itemgroups = VGachaItemGroup::select('*')->get();

                    $output = array();
                    $temp = null;
                    foreach ($itemgroups as $row) {
                        $temp = array(
                            $row->group_id . '-' . $row->item_group_name => $row->group_change,
                        );
                        array_push($output, $temp);
                    }
                    $arraygroupcat = array_merge([], ...$output);

                    //get gacha by category
                    $group_get = Gatcha::put($arraygroupcat)->spin();

                    $arrItemGroupget = explode("-", $group_get);
                    //$itemgroups = VItemEvents::select('*')->where('type', $arrItemGroupget[0])->get();

                    $itemgroups = VGachaItemEvents::select('*')->where('type', $arrItemGroupget[0])->where('item_count', '>', 0)->get();

                    $outputrize = array();
                    $tempprize = null;
                    foreach ($itemgroups as $row) {
                        $tempprize = array(
                            $row->item_id . '#' . $row->item_name => $row->change,
                        );
                        array_push($outputrize, $tempprize);
                    }
                    $arrayitemprize = array_merge([], ...$outputrize);

                    
                    //get gacha items
                    $item_get = Gatcha::put($arrayitemprize)->spin();

                    // echo "Congratulations you get " . $item_get;
                    $arritemGet = explode("#", $item_get);

                    
                    
                    $data =  VGachaItemVouchers::select('*')
                        ->where('item_id', $arritemGet[0])
                        ->inRandomOrder()
                        ->limit(1) // here is yours limit
                        ->first();
                    
                        $voucher_used = GachaVoucherTransactions::where('voucher_code', $data->voucher_code)->first();
                        

                } while ($voucher_used);

            } else {
                // Score less than 0.5 indicates suspicious activity. Return an error
                $error_output = "Something went wrong. Please try again later";
            }
            if ($data) {
                $data['points'] = $point_remaining - 10;
            }

            //$item_remaining = VGachaItemEvents::select(DB::raw('SUM(item_count) as items'))->where('event_id', '=', $data->event_id)->where('event_status', '=', 1)->groupBy('event_id')->get();
            
            

            DB::beginTransaction();
            $input['voucher_code'] = $data->voucher_code;
            $input['item_name'] = $data->item_name;
            $input['user_sn'] = Session::get('usersn');
            $input['event_id'] = $data->event_id;
            $input['created_at'] = Carbon::now()->toDateTimeString();
       
            GachaVoucherTransactions::create($input);

            DB::commit();
           
              
                


            $returnHTML = view('frontend.modalresult')->with('prize', $data)->render();
            //return response()->json(array('status' => 1, 'html' => $returnHTML, 'i' => $item_remaining[0]['items'], 'r' => $data['points']));
            return response()->json(array('status' => 1, 'html' => $returnHTML, 'r' => $data['points']));
        } catch (\Throwable $th) {
            //throw $th;
            $returnHTML = view('frontend.modalsold')->render();
            return response()->json(array('status' => 0, 'html' => $returnHTML));
        }
    }


    function transaction_history()
    {

        

        $enabled = DB::table('mgx_settings')->where('key', 'gacha_enabled')->first();
        
        if($enabled->value){
            if (!Session::has('userid')) {
                return redirect('/');
            } 

        } else {
            Session::flush();
            return redirect('/');
        }

        $transactions = GachaVoucherTransactions::select('*')->where('user_sn', Session::get('usersn'))->orderBy('updated_at', 'desc')->paginate(10);

        return view('frontend.history',  ['transactions' => $transactions, 'userid' => Session::get('userid')]);
    }

    public function downloadExcel($uid)
    {
        $time = \Carbon\Carbon::now()->timestamp;
        $data = GachaVoucherTransactions::select('item_name as Item', 'voucher_code as Code', 'created_at as Date')->where('user_sn', Session::get('usersn'))->get()->toArray();
        //dd($data);

        header('Content-Type: application/vnd.ms-excel');
        header('Cache-Control: max-age=0');

        $foo = Excel::create('spin-history-' . $uid . '_' . $time . '.xls', function ($excel) use ($data) {
            $excel->sheet('Sheet1', function ($sheet) use ($data) {
                //$sheet->fromArray($data);
            });
            //});
        })->download('xls');


        // Do your stuff here
        //$excel->exportSample();
        //dd($data);
        //dd($foo);
    }

    public function logout()
    {
        Session::flush();
        return redirect('/');
    }
}
