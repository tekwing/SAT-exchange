@extends('admin.master',['menu'=>'users','sub_menu'=>'user'])
@section('title', isset($title) ? $title : '')
@section('style')
<style>
.all{
    color:white;
}
</style>
@endsection
@section('content')
    <!-- breadcrumb -->
    <div class="custom-breadcrumb">
        <div class="row">
            <div class="col-12">
                <ul>
                    <li>{{__('User management')}}</li>
                    <li class="active-item">{{__('User Profile')}}</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /breadcrumb -->
    <!-- User Management -->
    <div class="user-management profile">
        <div class="row">
            <div class="col-12">
                <div class="profile-info padding-40">
                    <div class="row">
                        <div class="col-xl-4 mb-xl-0 mb-4">
                            <div class="user-info text-center">
                                <div class="avater-img">
                                    <img src="{{show_image($user->id,'user')}}" alt="">
                                </div>
                                <h4>{{$user->first_name.' '.$user->last_name}}</h4>
                                <p>{{$user->email}}</p>
                            </div>
                        </div>
                        <div class="col-xl-8">
                            <div class="profile-info-table">
                                <ul>
                                    <li>
                                        <span>{{__('Name')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user->first_name.' '.$user->last_name}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Phone Number')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user->phone}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Email')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user->email}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Email Verification')}}</span>
                                        <span class="dot">:</span>
                                        <span class=""><strong>{!! statusAction($user->is_verified) !!}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('KYC Verification')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{!! statusAction($user->kyc_verified) !!}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Active Status')}}</span>
                                        <span class="dot">:</span>
                                        <span>{!! statusAction($user->status) !!}</span>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-12 col-lg-3">
                <ul class="nav user-management-nav mb-3" id="pills-tab" role="tablist">


                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='general') active @endif nav-link " id="pills-user-tab"
                               data-toggle="pill" data-controls="general" href="#general" role="tab"
                               aria-controls="pills-user" aria-selected="true">
                                <span>{{__('Crypto Wallet Info')}}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='capcha') active @endif nav-link " id="pills-user-tab"
                               data-toggle="pill" data-controls="capcha" href="#capcha" role="tab"
                               aria-controls="pills-user" aria-selected="true">
                                <span>{{__('Crypto Deposit')}}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='email') active @endif nav-link " id="pills-add-user-tab"
                               data-toggle="pill" data-controls="email" href="#email" role="tab"
                               aria-controls="pills-add-user" aria-selected="true">
                                <span>{{__('Crypto Withdrawal')}} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='email_template') active @endif nav-link " id="pills-add-user-tab"
                               data-toggle="pill" data-controls="email_template" href="#email_template" role="tab"
                               aria-controls="pills-add-user" aria-selected="true">
                                <span>{{__('Classic Card Transaction')}} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='sms') active @endif nav-link " id="pills-sms-tab"
                               data-toggle="pill" data-controls="sms" href="#sms" role="tab" aria-controls="pills-sms"
                               aria-selected="true">
                                <span>{{__('INR Wallet')}} </span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='referral') active @endif nav-link "
                               id="pills-suspended-user-tab" data-toggle="pill" data-controls="referral"
                               href="#referral"
                               role="tab" aria-controls="pills-suspended-user" aria-selected="true">
                                <span>{{__('INR Deposit')}}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='maintenance_mode') active @endif nav-link "
                               id="pills-suspended-user-tab" data-toggle="pill" data-controls="maintenance_mode"
                               href="#maintenance_mode"
                               role="tab" aria-controls="pills-suspended-user" aria-selected="true">
                                <span>{{__('INR Withdrawal')}}</span>
                            </a>
                        </li>


                          <li class="nav-item">
                            <a class="@if(isset($tab) && $tab=='bankinfo') active @endif nav-link "
                               id="pills-suspended-user-tab" data-toggle="pill" data-controls="bankinfo"
                               href="#bankinfo"
                               role="tab" aria-controls="pills-suspended-user" aria-selected="true">
                                <span>{{__('Bank Info')}}</span>
                            </a>
                        </li>


                         </ul>
            </div>

            <div class="col-12 col-lg-9">

            <div class="tab-content" id="pills-tabContent">

            

          
                    <div class="tab-pane show @if(isset($tab) && $tab=='general')  active @endif" id="general"
                         role="tabpanel" aria-labelledby="pills-user-tab">
                        
                       <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Coin Type')}}</th>
                                <th>{{__('Balance')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet_info_count = DB::table('wallets')->where('user_id',$user->id)->where('balance','>',0)->where('coin_type','!=','INR')->count(); ?>

                            @if($wallet_info_count>0)

                            <?php $wallet_info = DB::table('wallets')->where('user_id',$user->id)->where('balance','>',0)->where('coin_type','!=','INR')->get(); ?>
                            @foreach($wallet_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->name}}</td>
                                <td class="all">{{$wallet_info_det->coin_type}}</td>
                                <td class="all"> {{$wallet_info_det->balance}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>

                    </div>
                    <div class="tab-pane show @if(isset($tab) && $tab=='capcha')  active @endif" id="capcha"
                         role="tabpanel" aria-labelledby="pills-user-tab">

                           <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Amount')}}</th>
                                 <th class="all">{{__('Status')}}</th>
                                <th>{{__('Created')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet_deposit_count = DB::table('currency_deposits')->where('user_id',$user->id)->where('currency','!=','INR')->count(); ?>

                            @if($wallet_deposit_count>0)

                            <?php $wallet_deposit_info = DB::table('currency_deposits')->where('user_id',$user->id)->where('currency','!=','INR')->get(); ?>
                            @foreach($wallet_deposit_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->currency}}</td>
                                <td class="all">{{$wallet_info_det->currency_amount}}</td>
                                <td class="all">{!! statusAction($wallet_info_det->status) !!}</td>
                                <td class="all"> {{$wallet_info_det->created_at}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>

                       
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane @if(isset($tab) && $tab=='email') show active @endif" id="email"
                         role="tabpanel" aria-labelledby="pills-add-user-tab">
                        <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Amount')}}</th>
                                 <th class="all">{{__('Status')}}</th>
                                <th>{{__('Created')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet_withdrawal_count = DB::table('fiat_withdrawals')->where('user_id',$user->id)->where('currency','!=','INR')->count(); ?>

                            @if($wallet_withdrawal_count>0)

                            <?php $wallet_withdrawal_info = DB::table('fiat_withdrawals')->where('user_id',$user->id)->where('currency','!=','INR')->get(); ?>
                            @foreach($wallet_withdrawal_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->currency}}</td>
                                <td class="all">{{$wallet_info_det->coin_amount}}</td>
                                <td class="all">{!! statusAction($wallet_info_det->status) !!}</td>
                                <td class="all"> {{$wallet_info_det->created_at}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>
                    </div>
                    <div class="tab-pane @if(isset($tab) && $tab=='email_template') show active @endif" id="email_template"
                         role="tabpanel" aria-labelledby="pills-add-user-tab">

                          <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Card From')}}</th>
                                <th class="all">{{__('Card To')}}</th>
                                 <th class="all">{{__('Amount')}}</th>
                                 <th class="all">{{__('Remarks')}}</th>
                                <th>{{__('Created')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet_card_count = DB::table('card_transactions')->where('trans_from',$user->id)->count(); ?>

                            @if($wallet_card_count > 0)

                            <?php $wallet_card_info = DB::table('card_transactions')->where('trans_from',$user->id)->orderBy('trans_id','DESC')->get(); ?>
                            @foreach($wallet_card_info as $wallet_info_det)

                            <?php $user_from =  DB::table('users')->where('id',$wallet_info_det->trans_from)->first(); ?>

                             <?php $user_to =  DB::table('users')->where('id',$wallet_info_det->trans_to)->first(); ?>

                                <tr>
                                <td class="all">{{$user_from->classic_card_no}}</td>
                                <td class="all">{{$user_to->classic_card_no}}</td>
                                <td class="all">{{$wallet_info_det->trans_amount}}</td>
                                <td class="all">{{$wallet_info_det->trans_remark}}</td>
                                <td class="all"> {{$wallet_info_det->created_at}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>
                       
                    </div>
                    <div class="tab-pane @if(isset($tab) && $tab=='sms') show active @endif" id="sms" role="tabpanel"
                         aria-labelledby="pills-sms-tab">

                          <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Coin Type')}}</th>
                                <th>{{__('Balance')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet_info_count = DB::table('wallets')->where('user_id',$user->id)->where('balance','>',0)->where('coin_type','=','INR')->count(); ?>

                            @if($wallet_info_count>0)

                            <?php $wallet_info = DB::table('wallets')->where('user_id',$user->id)->where('balance','>',0)->where('coin_type','=','INR')->get(); ?>
                            @foreach($wallet_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->name}}</td>
                                <td class="all">{{$wallet_info_det->coin_type}}</td>
                                <td class="all"> {{$wallet_info_det->balance}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>
                       
                    </div>
                    <div class="tab-pane @if(isset($tab) && $tab=='referral') show active @endif" id="referral"
                         role="tabpanel" aria-labelledby="pills-suspended-user-tab">

                           <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Amount')}}</th>
                                 <th class="all">{{__('Status')}}</th>
                                <th>{{__('Created')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet__inr_deposit_count = DB::table('currency_deposits')->where('user_id',$user->id)->where('currency','=','INR')->count(); ?>

                            @if($wallet__inr_deposit_count>0)

                            <?php $wallet_inr_deposit_info = DB::table('currency_deposits')->where('user_id',$user->id)->where('currency','=','INR')->orderBy('id','DESC')->get(); ?>
                            @foreach($wallet_inr_deposit_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->currency}}</td>
                                <td class="all">{{$wallet_info_det->currency_amount}}</td>
                                <td class="all">{!! statusAction($wallet_info_det->status) !!}</td>
                                <td class="all"> {{$wallet_info_det->created_at}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>
                       
                    </div>
                    <div class="tab-pane @if(isset($tab) && $tab=='maintenance_mode') show active @endif" id="maintenance_mode"
                         role="tabpanel" aria-labelledby="pills-suspended-user-tab">

                         

                          <table id="table" class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('Wallet')}}</th>
                                <th class="all">{{__('Amount')}}</th>
                                 <th class="all">{{__('Status')}}</th>
                                <th>{{__('Created')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            <?php $wallet__inr_withdrawal_count = DB::table('fiat_withdrawals')->where('user_id',$user->id)->where('currency','=','INR')->count(); ?>

                            @if($wallet__inr_withdrawal_count>0)

                            <?php $wallet_inr_withdrawal_info = DB::table('fiat_withdrawals')->where('user_id',$user->id)->where('currency','=','INR')->orderBy('id','DESC')->get(); ?>
                            @foreach($wallet_inr_withdrawal_info as $wallet_info_det)
                                <tr>
                                <td class="all">{{$wallet_info_det->currency}}</td>
                                <td class="all">{{$wallet_info_det->coin_amount}}</td>
                                <td class="all">{!! statusAction($wallet_info_det->status) !!}</td>
                                <td class="all"> {{$wallet_info_det->created_at}}</td>
                            </tr>
                            @endforeach

                            @endif
                            </tbody>
                        </table>
                       
                    </div>

                     <div class="tab-pane @if(isset($tab) && $tab=='bankinfo') show active @endif" id="bankinfo"
                         role="tabpanel" aria-labelledby="pills-suspended-user-tab">

                    <?php $user_bank_count = DB::table('user_banks')->where('user_id',$user->id)->count(); ?>

                    @if($user_bank_count > 0) 

                    <?php $user_bank = DB::table('user_banks')->where('user_id',$user->id)->first(); ?>



                         <div class="profile-info-table">
                                <ul>
                                    <li>
                                        <span>{{__('Account Number')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user_bank->swift_code}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('IFSC')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user_bank->iban}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Account Holder Name')}}</span>
                                        <span class="dot">:</span>
                                        <span><strong>{{$user_bank->account_holder_name}}</strong></span>
                                    </li>
                                    <li>
                                        <span>{{__('Bank Name')}}</span>
                                        <span class="dot">:</span>
                                        <span class="">{{$user_bank->bank_name}}</span>
                                    </li>
                                     <li>
                                        <span>{{__('Account Holder Address')}}</span>
                                        <span class="dot">:</span>
                                        <span class="">{{$user_bank->account_holder_address}}</span>
                                    </li>

                                    

                                
                                </ul>
                            </div>

                            @endif


</div>

                   
            </div>

              

</div>
           

 


    <!-- /User Management -->
@endsection

@section('script')

<script>
        (function ($) {
            "use strict";

            $('.nav-link').on('click', function () {
                $('.nav-link').removeClass('active');
                $(this).addClass('active');
                var str = '#' + $(this).data('controls');
                $('.tab-pane').removeClass('show active');
                $(str).addClass('show active');
            });

            
        })(jQuery)
    </script>
@endsection
