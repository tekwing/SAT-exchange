@extends('admin.master',['menu'=>'wallet'])
@section('title', isset($title) ? $title : '')
@section('style')
@endsection
@section('content')
    <!-- breadcrumb -->
    <div class="custom-breadcrumb">
        <div class="row">
            <div class="col-12">
                <ul>
                    <li  class="active-item">{{__('Classic Card Transaction')}}</li>
                </ul>
            </div>
        </div>
    </div>
    <!-- /breadcrumb -->

    <?php         $transactions = DB::table('card_transactions')->paginate(10);  ?>

    <!-- User Management -->
    <div class="user-management pt-4">
        <div class="row">
            <div class="col-12">
                <div class="table-area">
                    <div class="table-responsive">
                        <table class="table table-borderless custom-table display text-lg-center" width="100%">
                            <thead>
                            <tr>
                                <th class="all">{{__('ID')}}</th>
                                <th>{{__('Classic Card From')}}</th>
                                <th>{{__('Classic Card To')}}</th>
                                <th>{{__('Amount')}}</th>
                                <th>{{__('Date')}}</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($transactions as $transactions_list)

                            <?php $from_card_number = DB::table('users')->where('id',$transactions_list->trans_from)->first(); ?>

                            <?php $to_card_number = DB::table('users')->where('id',$transactions_list->trans_to)->first(); ?>


                            <tr>

                             <td >{{$transactions_list->trans_id}}</td>
                                <td>{{$from_card_number->classic_card_no}}</td>
                                <td>{{$to_card_number->classic_card_no}}</td>
                                <td>{{$transactions_list->trans_amount}}</td>
                                <td>{{$transactions_list->created_at}}</td>
                                </tr>

                            @endforeach
                            </tbody>
                        </table>

                       
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- /User Management -->
@endsection

@section('script')
    <script>
        (function($) {
            "use strict";
            $('#table').DataTable({
                processing: true,
                serverSide: true,
                pageLength: 10,
                bLengthChange: true,
                responsive: true,
                ajax: '{{route('adminWalletSendList')}}',
                order: [4, 'desc'],
                autoWidth: false,
                language: {
                    paginate: {
                        next: 'Next &#8250;',
                        previous: '&#8249; Previous'
                    }
                },
                columns: [
                    {"data": "coin_type"},
                    {"data": "user_name"},
                    {"data": "email", name: 'users.email'},
                    {"data": "amount"},
                    // {"data": "updated_by"},
                    {"data": "created_at"},
                    {"data": "actions"}
                ]
            });
        })(jQuery)
    </script>
@endsection
