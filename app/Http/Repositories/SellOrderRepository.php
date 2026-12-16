<?php

namespace App\Http\Repositories;


use App\Model\Sell;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;


class SellOrderRepository extends CommonRepository
{
    function __construct($model) {
        parent::__construct($model);
    }

    public function getOrders()
    {
        return Sell::select(DB::raw("users.email as email, base_coin_table.coin_type as base_coin, trade_coin_table.coin_type as trade_coin, price,
                                                amount,processed,sells.status,TRUNCATE((amount - processed), 8) as remaining,
                                                is_market, sells.created_at,sells.deleted_at"))
            ->join('users',['users.id' => 'sells.user_id'])
            ->join('coins as base_coin_table',['base_coin_id' => 'base_coin_table.id'])
            ->join('coins as trade_coin_table',['trade_coin_id' => 'trade_coin_table.id'])
            ->withTrashed();
    }


    public function getAllOrders($base_coin_id, $trade_coin_id)
    {
        if (true || (env('APP_ENV') == 'local') || (env('APP_ENV') == 'dev') || (env('APP_ENV') == 'production')) {
            if(getUserId()) {
                $filterSells = DB::table(DB::raw('(select base_coin_id,trade_coin_id, TRUNCATE(price,8) as price, TRUNCATE(sum(amount-processed),8) as amount, TRUNCATE(sum((amount - processed) * price), 8) as total, status, processed, created_at
                                        from sells
                                        where base_coin_id = ' . $base_coin_id . ' and trade_coin_id = ' . $trade_coin_id . ' and  status = 0 and is_market = 0 and deleted_at IS NULL
                                        group by base_coin_id,trade_coin_id,price)
                                     t1'))
                    ->leftJoin('favourite_order_books', ['favourite_order_books.price' => 't1.price',
                        'favourite_order_books.base_coin_id' => 't1.base_coin_id',
                        'favourite_order_books.trade_coin_id' => 't1.trade_coin_id',
                        'favourite_order_books.user_id' => DB::raw(getUserId()),
                        'favourite_order_books.type' => DB::raw("'sell'")])
                    ->leftJoin(DB::raw('(select TRUNCATE(sum(amount-processed),8) as amount ,price from sells where user_id =' . getUserId() . ' and base_coin_id = ' . $base_coin_id . ' and trade_coin_id = ' . $trade_coin_id . ' and  status = 0 and is_market = 0 and deleted_at IS NULL group by price) t2'), ['t1.price' => 't2.price'])
                    ->select('t1.created_at','t1.status', 't1.processed','t1.price', 't1.amount', 't1.total', 't2.amount as my_size', 'favourite_order_books.id as is_favorite')
                    ->orderBy('t1.price', 'ASC');
            }else{
                if($base_coin_id != 0){
                    $filterSells = DB::table(DB::raw('(select base_coin_id,trade_coin_id, TRUNCATE(price,8) as price, TRUNCATE(sum(amount-processed),8) as amount, TRUNCATE(sum((amount - processed) * price), 8) as total, status, processed, created_at
                                        from sells
                                        where base_coin_id = ' . $base_coin_id . ' and trade_coin_id = ' . $trade_coin_id . ' and  status = 0 and is_market = 0 and deleted_at IS NULL
                                        group by base_coin_id,trade_coin_id,price)
                                     t1'))
                    ->leftJoin('favourite_order_books', ['favourite_order_books.price' => 't1.price',
                        'favourite_order_books.base_coin_id' => 't1.base_coin_id',
                        'favourite_order_books.trade_coin_id' => 't1.trade_coin_id',
                        'favourite_order_books.user_id' => DB::raw(0),
                        'favourite_order_books.type' => DB::raw("'sell'")])
                    ->select('t1.created_at','t1.status', 't1.processed','t1.price', 't1.amount', 't1.total', DB::raw('0 as my_size'), 'favourite_order_books.id as is_favorite')
                    ->orderBy('t1.price', 'ASC');
                }else{

                     $filterSells = DB::table(DB::raw('(select base_coin_id,trade_coin_id, TRUNCATE(price,8) as price, TRUNCATE(sum(amount-processed),8) as amount, TRUNCATE(sum((amount - processed) * price), 8) as total, status, processed, created_at
                                        from sells
                                        where  status = 0 and is_market = 0 and deleted_at IS NULL
                                        group by base_coin_id,trade_coin_id,price)
                                     t1'))
                    ->select('t1.created_at','t1.status', 't1.processed','t1.price', 't1.amount', 't1.total', DB::raw('0 as my_size'))
                    ->orderBy('t1.price', 'ASC');

                }
               
            }
        }

        return $filterSells;
    }

    public function getTotalAmount($base_coin_id, $trade_coin_id)
    {
        if (true || (env('APP_ENV') == 'local') || (env('APP_ENV') == 'dev')) {
            return DB::table('sells')
                ->where(['base_coin_id' => $base_coin_id, 'trade_coin_id' => $trade_coin_id, 'status' => '0', 'is_market' => 0, 'deleted_at' => null])
                ->select('status', DB::raw('TRUNCATE(SUM(amount - processed),8) as total'))->groupBy('status')
                ->get();
        }
    }

    public function getPrice($base_coin_id, $trade_coin_id)
    {
        return Sell::where(['base_coin_id' => $base_coin_id, 'trade_coin_id' => $trade_coin_id, 'is_market' => 0, 'status' => 0])->min('price');
    }

    public function getSellMarketPrice($baseCoinId, $tradeCoinId, $amount){//lowest sell price
        try {
            $i = null;
            DB::statement(DB::raw('set @total=0'));
            $objects = DB::select('SELECT id, price, amount, processed, total_offers from (SELECT id, price, amount, processed, @total := @total + Truncate(amount-processed, 8) AS total_offers FROM sells where base_coin_id = ' . $baseCoinId . ' and trade_coin_id = ' . $tradeCoinId . ' and is_market = 0 and status= 0 ORDER BY price asc) tmp
          where tmp.total_offers < ' . $amount . ' or (tmp.total_offers >= ' . $amount . ' AND (tmp.total_offers - Truncate(amount-processed, 8)) < ' . $amount .')');

            $price = 0.0;
            foreach ($objects as $i => $obj) {
                $price = bcadd($obj->price, $price);
            }

            return bcdiv($price, $i + 1);
        }catch (\Exception $e){
            return 0;
        }
    }

    public function getOnOrderBalance($baseCoinId, $tradeCoinId,$userId)
    {
        return  DB::table('sells')
            ->where(['user_id' => $userId,'base_coin_id' => $baseCoinId, 'trade_coin_id' => $tradeCoinId, 'status' => '0', 'is_market' => 0, 'deleted_at' => null])
            ->select( DB::raw('TRUNCATE(SUM((amount - processed)),8) as total'))
            ->get();
    }

    public function getMyOrders($baseCoinId, $tradeCoinId, $userId,$status)
    {
//        if(getUserId()) {
        if($userId) {

            if($baseCoinId != 0){

                  return Sell::where(['sells.user_id' => $userId, 'sells.base_coin_id' => $baseCoinId, 'sells.trade_coin_id' => $tradeCoinId, 'sells.status' => $status, 'sells.is_market' => 0])
                  ->leftJoin('coins as base_coin_table',['base_coin_id' => 'base_coin_table.id'])
                ->leftJoin('coins as trade_coin_table',['trade_coin_id' => 'trade_coin_table.id'])
                ->select(DB::raw("'sell' as type"), 'sells.id','sells.price', 'sells.created_at','sells.base_coin_id','sells.trade_coin_id','base_coin_table.coin_type as base_coin', 'trade_coin_table.coin_type as trade_coin',
                    DB::raw("amount as actual_amount"), 'sells.processed', 'sells.status', DB::raw("TRUNCATE((amount) * price, 8) as actual_total"),
                    DB::raw('TRUNCATE((amount - processed), 8) as amount, TRUNCATE((amount - processed) * price, 8) as total,
                   sells.service_fee as fees,sells.tds as tds'));

            }else{

                  return Sell::where(['sells.user_id' => $userId, 'sells.status' => $status, 'sells.is_market' => 0])
                   ->leftJoin('coins as base_coin_table',['base_coin_id' => 'base_coin_table.id'])
                ->leftJoin('coins as trade_coin_table',['trade_coin_id' => 'trade_coin_table.id'])
                  ->orderBy('id', 'DESC')
               ->select(DB::raw("'sell' as type"), 'sells.id','sells.price', 'sells.created_at','sells.base_coin_id','sells.trade_coin_id','base_coin_table.coin_type as base_coin', 'trade_coin_table.coin_type as trade_coin',
                    DB::raw("amount as actual_amount"), 'sells.processed', 'sells.status', DB::raw("TRUNCATE((amount) * price, 8) as actual_total"),
                    DB::raw('TRUNCATE((amount - processed), 8) as amount, TRUNCATE((amount - processed) * price, 8) as total,
                   sells.service_fee as fees,sells.tds as tds'));

            }
          
        }else{
            return Sell::where(['user_id' => 0, 'base_coin_id' => $baseCoinId, 'trade_coin_id' => $tradeCoinId, 'status' => $status, 'is_market' => 0])
              ->orderBy('id', 'DESC')
                ->select(DB::raw("'sell' as type"), 'id','price', 'created_at', DB::raw('TRUNCATE((amount - processed), 8) as amount, TRUNCATE((amount - processed) * price, 8) as total,
                    service_fee as fees,tds as tds'));
        }
    }

}
