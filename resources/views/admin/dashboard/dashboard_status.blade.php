<div class="row">
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-read">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total User')}}</p>
                        <h3>{{$total_user}}</h3>
                        <a href="{{ route('adminUsers') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/team.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-average">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total User Coin')}}</p>
                        <h3>{{number_format($total_coin,2)}} BTC</h3>
                        <a href="{{ route('adminUserCoinList') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/money.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-average">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Earning')}}</p>
                        <h3>{{number_format($total_earning,8)}}</h3>
                        <a href="{{ route('adminEarningReport') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-read">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Active Buy Order')}}</p>
                        <h3>{{$active_buy}}</h3>
                        <a href="{{ route('adminAllOrdersHistoryBuy') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/money.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Active Sell Order')}}</p>
                        <h3>{{$active_sell}}</h3>
                        <a href="{{ route('adminAllOrdersHistorySell') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/money.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Transaction')}}</p>
                        <h3>{{number_format($total_transaction,2)}}</h3>
                        <a href="{{ route('adminAllTransactionHistory') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php $maker_fee_usdt = DB::table('sells')->where('base_coin_id',2)->where('status',1)->sum('service_fee'); ?>

    <?php $taker_fee_usdt = DB::table('buys')->where('base_coin_id',2)->where('status',1)->sum('service_fee'); ?>

        <?php $maker_fee_inr = DB::table('sells')->where('base_coin_id',24)->where('status',1)->sum('service_fee'); ?>

    <?php $taker_fee_inr = DB::table('buys')->where('base_coin_id',24)->where('status',1)->sum('service_fee'); ?>

        <?php $maker_tds_usdt = DB::table('sells')->where('base_coin_id',2)->where('status',1)->sum('tds'); ?>

    <?php $taker_tds_usdt = DB::table('buys')->where('base_coin_id',2)->where('status',1)->sum('tds'); ?>

        <?php $maker_tds_inr = DB::table('sells')->where('base_coin_id',24)->where('status',1)->sum('tds'); ?>

       <?php $inr_withdrawal_pending = DB::table('fiat_withdrawals')->where('status',0)->sum('coin_amount'); ?>

        <?php $inr_withdrawal_success = DB::table('fiat_withdrawals')->where('status',1)->sum('coin_amount'); ?>

        <?php $classic_card = DB::table('card_transactions')->sum('trans_amount'); ?>

 <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Maker Fee (USDT)')}}</p>
                        <h3>{{number_format($maker_fee_usdt,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/tax1.png')}}"  style="color:white" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Taker Fee (USDT)')}}</p>
                        <h3>{{number_format($taker_fee_usdt,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Maker Fee (INR)')}}</p>
                        <h3>{{number_format($maker_fee_inr,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


     <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Taker Fee (INR)')}}</p>
                        <h3>{{number_format($taker_fee_inr,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


      <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Maker TDS (USDT)')}}</p>
                        <h3>{{number_format($maker_tds_usdt,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>



  <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Taker TDS (USDT)')}}</p>
                        <h3>{{number_format($taker_tds_usdt,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

  <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Maker TDS (INR)')}}</p>
                        <h3>{{number_format($maker_tds_inr,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>



 <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Deposit Pending (INR)')}}</p>
                        <h3>{{number_format($total_transaction,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Deposit Completed (INR)')}}</p>
                        <h3>{{number_format($total_transaction,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>



 <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Withdrawal Pending (INR)')}}</p>
                        <h3>{{number_format($inr_withdrawal_pending,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>


 <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Total Withdrawal Completed (INR)')}}</p>
                        <h3>{{number_format($inr_withdrawal_success,2)}}</h3>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>



 <div class="col-xl-4 col-md-6 col-12 mb-4">
        <div class="card status-card status-card-bg-orange">
            <div class="card-body py-0">
                <div class="status-card-inner">
                    <div class="content">
                        <p>{{__('Classic card history')}}</p>
                        <h3>{{number_format($classic_card,2)}}</h3>
                          <a href="{{ route('adminTransactionHistoryCard') }}" class=" mt-3 btn btn-sm btn-warning">{{__("Show More")}}</a>
                    </div>
                    <div class="icon">
                        <img src="{{asset('assets/admin/images/status-icons/funds.svg')}}" class="img-fluid" alt="">
                    </div>
                </div>
            </div>
        </div>
    </div>





</div>
