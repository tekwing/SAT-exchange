<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Services\CoinPairService;
use App\Http\Services\DashboardService;
use App\Http\Services\Logger;
use App\Http\Services\TradingViewChartService;
use App\Model\AdminSetting;
use App\Model\CoinPair;
use http\Client;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExchangeController extends Controller
{
    private $service;
    private $coinPairService;
    private $logger;
    public function __construct()
    {
        $this->service = new DashboardService();
        $this->coinPairService = new CoinPairService();
        $this->logger = new Logger();
    }

    public function appExchangeGetAllPair()
    {
        $pairservice = new CoinPairService();
        $pairs = $pairservice->getAllCoinPairs()['data'];
        return responseData(true,__('Success'),$pairs);
    }

    /**
     * specific exchange dashboard data
     * @param Request $request
     * @param $pair
     * @return array
     */
    public function appExchangeDashboard(Request $request, $pair=null){

        
        $data['title'] = __('Exchange');
        $data['success'] = true;
        $data['message'] = __("Success");
        $data['broadcast_port'] = env('BROADCAST_PORT');
        $data['app_key'] = env('PUSHER_APP_KEY');
        $data['cluster'] = env('PUSHER_APP_CLUSTER');

       

        if(Auth::guard('api')->check())  {
            create_coin_wallet(getUserId());
        }

        

        $data['pair_status'] = true;
        if(isset($pair)) {
            $ar =  explode('_',$pair);
            if (empty($request->base_coin_id) || empty($request->trade_coin_id)) {
                $tradeCoinId = get_coin_id($ar[0]);
                $baseCoinId = get_coin_id($ar[1]);

                if (checkPair($baseCoinId,$tradeCoinId)) {
                    $request->merge([
                        'base_coin_id' => $baseCoinId,
                        'trade_coin_id' => $tradeCoinId,
                    ]);
                } else {
                    $data['pair_status'] = false;
                    $firstPair = getFirstPair();
                    if ($firstPair) {
                        $request->merge([
                            'base_coin_id' => $firstPair->parent_coin_id,
                            'trade_coin_id' => $firstPair->child_coin_id,
                        ]);
                    } else {
                        $request->merge([
                            'base_coin_id' => $baseCoinId,
                            'trade_coin_id' => $tradeCoinId,
                        ]);
                    }
                }
            }
        } else {

            

            $request->merge([
                'base_coin_id' => get_default_base_coin_id(),
                'trade_coin_id' => get_default_trade_coin_id(),
            ]);
        }

        $request->merge([
            'dashboard_type' => 'dashboard'
        ]);

         

        if (checkPair($request->base_coin_id,$request->trade_coin_id)) {

            

            $pairservice = new CoinPairService();
            $data['pairs'] = $pairservice->getAllCoinPairs()['data'];
            $data['order_data'] = $this->service->getOrderData($request)['data'];
            
            $data['fees_settings'] = $this->userFeesSettings();
             
            $data['last_price_data'] = $this->service->getDashboardMarketTradeDataTwo($request->base_coin_id, $request->trade_coin_id,2);

            return $data; 

        } else {
            $data['success'] = false;
            $data['message'] = __("Pair not found");
        }
        return $data;
    }

    // get fees settings
    public function userFeesSettings()
    {
        if(Auth::guard('api')->check())  {
            $fees = calculated_fee_limit(getUserId());
        } else {
            $fees = [];
        }
        return $fees;
    }
    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExchangeAllOrdersApp(Request $request){
        $data = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $response = $this->service->getOrders($request)['data'];
            $data = [
                'success' => true,
                'data' => $response,
                'message' => 'All Orders'
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            $this->logger->log('getExchangeAllOrders', $e->getMessage());
            return response()->json($data);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExchangeAllBuyOrdersApp(Request $request)
    {
        $response = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $data['title'] = __('All Open Buy Order History of '.$request->trade_coin_type.'/'.$request->base_coin_type);
            $data['type'] = 'buy';
            $data['sub_menu'] = 'buy_order';
            $data['tradeCoinId'] = get_coin_id($request->trade_coin_type);
            $data['baseCoinId'] = get_coin_id($request->base_coin_type);
            $data['items'] = $this->service->getOrders($request)['data']['orders'];
            $response = [
                'success' => true,
                'data' => $data,
                'message' => 'All Buy Orders'
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            $this->logger->log('getExchangeAllBuyOrdersApp', $e->getMessage());
            return response()->json($response);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExchangeAllSellOrdersApp(Request $request)
    {
        $response = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $data['title'] = __('All Open Sell Order History of '.$request->trade_coin_type.'/'.$request->base_coin_type);
            $data['type'] = 'sell';
            $data['sub_menu'] = 'buy_order';
            $data['tradeCoinId'] = get_coin_id($request->trade_coin_type);
            $data['baseCoinId'] = get_coin_id($request->base_coin_type);
            $data['items'] = $this->service->getOrders($request)['data']['orders'];
            $response = [
                'success' => true,
                'data' => $data,
                'message' => 'All Sell Orders'
            ];
            return response()->json($response);
        } catch (\Exception $e) {
            $this->logger->log('getExchangeAllSellOrdersApp', $e->getMessage());
            return response()->json($response);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getExchangeMarketTradesApp(Request $request)
    {
        $data = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $response = $this->service->getMarketTransactions($request)['data'];
            $data = [
                'success' => true,
                'data' => $response,
                'message'=>'All Market Trades'
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            $this->logger->log('getExchangeMarketOrders', $e->getMessage());
            return response()->json($data);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyExchangeOrdersApp(Request $request)
    {
        $data = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $response = $this->service->getMyOrders($request)['data'];
            $data = [
                'success' => true,
                'data' => $response,
                'message' => __('My Exchange Orders')
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            $this->logger->log('getMyExchangeOrders', $e->getMessage());
            return response()->json($data);
        }
    }

    /**
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMyExchangeTradesApp(Request $request)
    {
        $data = [
            'success' => false,
            'data' => [],
            'message'=>__('Something went wrong')
        ];
        try {
            $response = $this->service->getMyTradeHistory($request)['data'];
            $data = [
                'success' => true,
                'data' => $response,
                'message' => __('My Exchange Trades')
            ];
            return response()->json($data);
        } catch (\Exception $e) {
            $this->logger->log('getMyExchangeTrades', $e->getMessage());
            return response()->json($data);
        }
    }

      public function insertExchangeChartDataApp(Request $request){

       $json = "[{ time: '2024-04-28', open: 93.990, high: 93.990, low: 93.990, close: 93.990 },{ time: '2024-04-29', open: 94.849, high: 94.849, low: 94.849, close: 94.849 },{ time: '2024-04-30', open: 94.848, high: 94.848, low: 94.837, close: 94.837 },{ time: '2024-05-01',  open: 94.870, high: 94.870, low: 76.000, close: 94.695 },{ time: '2024-05-02', open: 94.695, high: 94.695, low: 94.695, close: 94.695 },{ time: '2024-05-03', open: 76.002, high: 93.498, low: 76.002, close: 93.498 },{ time: '2024-05-04', open: 93.498, high: 93.498, low: 93.498, close: 93.498 },{ time: '2024-05-05', open: 93.170, high: 93.170, low: 93.170, close: 93.170 },{ time: '2024-05-06', open: 80.289, high: 80.500, low: 80.289, close: 80.500 },{ time: '2024-05-07', open: 93.195, high: 93.195, low: 93.000, close: 93.194 }]";


$newjson = '[{ "time": "2024-04-28", "open": 93.990, "high": 93.990, "low": 93.990, "close": 93.990 }]';
$data = json_decode($newjson,true);

print_r($data);

/*
foreach($data as $json_data){
    echo $json_data['time'];
}*/

      }

    public function getExchangeChartDataApp(Request $request){
        $service = new DashboardService();
        if (empty($request->base_coin_id) || empty($request->trade_coin_id)) {
            $tradeCoinId = $service->_getTradeCoin();
            $baseCoinId = $service->_getBaseCoin();
            $request->merge([
                'base_coin_id' => $baseCoinId,
                'trade_coin_id' => $tradeCoinId,
            ]);
        }
        $interval = $request->input('interval', 1440);
        $baseCoinId = $request->base_coin_id;
        $tradeCoinId = $request->trade_coin_id;
        $startTime = $request->input('start_time', strtotime(now()) - 8640000);
        $endTime = $request->input('end_time', strtotime(now()));
        $chartService = new TradingViewChartService();
      /*  if($startTime >= $endTime){
            return response()->json([
                'success' => false,
                'message' => __('start.time.is.always.big.than.end.time')
            ]);
        }*/
       $data = $chartService->getChartData($startTime, $endTime, $interval, $baseCoinId, $tradeCoinId);

    /* $data['start_time'] = date("Y/m/d h:i:s A T",$startTime);

     $data['endTime'] = date("Y/m/d h:i:s A T",$endTime);

     $data['interval'] = $interval;

     $data['baseCoinId'] = $baseCoinId;

     $data['tradeCoinId'] = $tradeCoinId;*/

        $response = [
            'success' => true,
            'message' => __('Success'),
            'dataType' => 'own',
            'data' => $data
        ];
        return $response;

    }


    public function deleteMyOrderApp(Request $request)
    {
        $dashboardService = new DashboardService();
        $response = $dashboardService->deleteOrder($request);

        return response()->json($response);
    }

}
