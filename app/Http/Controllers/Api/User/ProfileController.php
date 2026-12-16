<?php

namespace App\Http\Controllers\Api\User;

use App\Http\Controllers\Controller;
use App\Http\Repositories\AffiliateRepository;
use App\Http\Requests\Api\ChangePasswordRequest;
use App\Http\Requests\Api\ProfileUpdateRequest;
use App\Http\Requests\Api\UpdateCurrencyRequest;
use App\Http\Requests\driveingVerification;
use App\Http\Requests\passportVerification;
use App\Http\Requests\ProfileDeleteRequest;
use App\Http\Requests\voterCardVerification;
use App\Http\Requests\verificationNid;
use App\Http\Services\Logger;
use App\Http\Services\UserService;
use App\Model\ActivityLog;
use App\Model\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Http\Services\ThirdPartyKYCService;
use Illuminate\Support\Facades\DB;

class ProfileController extends Controller
{
    private $service;
    private $logger;
    protected $affiliateRepository;
    protected $thirdPartyKYCService;
    public function __construct(AffiliateRepository $affiliateRepository)
    {
        $this->affiliateRepository = $affiliateRepository;
        $this->service = new UserService();
        $this->logger = new Logger();
        $this->thirdPartyKYCService = new ThirdPartyKYCService;
    }

    /**
     * user profile
     * @return \Illuminate\Http\JsonResponse
     */
    public function profile()
    {
        try {
          return  $response = $this->service->userProfile(Auth::id());
        } catch (\Exception $e) {
            $this->logger->log('profile', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * update profile
     * @param ProfileUpdateRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateProfile(ProfileUpdateRequest $request)
    {
        try {
            $response = $this->service->userProfileUpdate($request,Auth::id());
        } catch (\Exception $e) {
            $this->logger->log('updateProfile', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }



 public function getcardtransactionhistoryReceive(Request $request){

        $list =   DB::table('card_transactions')->where('trans_to',$request->user_id)->orderBy('trans_id','desc')->get();

        $data = [];

        $i=0;


        foreach($list as $newdata){

            $user_from = DB::table('users')->where('id',$newdata->trans_from)->first();
             $user_to = DB::table('users')->where('id',$newdata->trans_to)->first();

            $data[$i]['trans_id'] = $newdata->trans_id;
             $data[$i]['trans_from'] = $user_to->classic_card_no; 
              $data[$i]['trans_to'] = $user_from->classic_card_no;
               $data[$i]['trans_amount'] = $newdata->trans_amount;
                $data[$i]['trans_status'] = $newdata->trans_status;
                 $data[$i]['trans_remark'] = $newdata->trans_remark;
                  $data[$i]['trans_fee'] = $newdata->trans_fee;
                   $data[$i]['createdAt'] = $newdata->created_at;

                   $i++;


        }


       $response = ['success' => true,'message' => __('Transaction details'), 'data' => $data];


        return response()->json($response);

    }
    public function getcardtransactionhistory(Request $request){

        $list =   DB::table('card_transactions')->where('trans_from',$request->user_id)->orderBy('trans_id','desc')->get();

        $data = [];

        $i=0;


        foreach($list as $newdata){

            $user_from = DB::table('users')->where('id',$newdata->trans_from)->first();
             $user_to = DB::table('users')->where('id',$newdata->trans_to)->first();

            $data[$i]['trans_id'] = $newdata->trans_id;
             $data[$i]['trans_from'] = $user_from->classic_card_no;
              $data[$i]['trans_to'] = $user_to->classic_card_no;
               $data[$i]['trans_amount'] = $newdata->trans_amount;
                $data[$i]['trans_status'] = $newdata->trans_status;
                 $data[$i]['trans_remark'] = $newdata->trans_remark;
                  $data[$i]['trans_fee'] = $newdata->trans_fee;
                   $data[$i]['createdAt'] = $newdata->created_at;

                   $i++;


        }


       $response = ['success' => true,'message' => __('Transaction details'), 'data' => $data];


        return response()->json($response);

    }

    public function getname(Request $request){

         $user_count = DB::table('users')->where('classic_card_no',$request->cardnumber)->count();

          if($user_count < 1){

                     $response = ['success' => false,'message' => __('Invalid card number'), 'data' => [] ];

                }else{


                     $user = DB::table('users')->where('classic_card_no',$request->cardnumber)->first();

                      $response = ['success' => true,'message' => __('Amount trasferred successfully'), 'data' => $user];

                }

                 return response()->json($response);


    }

      public function sendcardamount(Request $request)
    {
        try {

                $user = DB::table('users')->where('id',$request->user_id)->first();

                 $user_count = DB::table('users')->where('classic_card_no',$request->cardnumber)->count();

                $user_wallet = DB::table('wallets')->where('user_id',$request->user_id)->where('coin_type','INR')->first();


                if($request->amount > $user_wallet->balance ){

                     $response = ['success' => false,'message' => __('Dont have enough balance to transfer'), 'data' => $user];

                }else if($user_count < 1){

                     $response = ['success' => false,'message' => __('Invalid card number'), 'data' => $user ];

                }else{

                    $credituser =  DB::table('users')->where('classic_card_no',$request->cardnumber)->first();

                    $newbalance = $user_wallet->balance - $request->amount;

                    $response_update = DB::table('wallets')->where('user_id',$request->user_id)->where('coin_type','INR')->update(['balance' => $newbalance]);

                    $user_to = DB::table('users')->where('classic_card_no',$request->cardnumber)->first();

                    $user_to_wallet = DB::table('wallets')->where('user_id',$user_to->id)->where('coin_type','INR')->first();

                    $newbalance_user = $user_to_wallet->balance + $request->amount;


                    $response_update_new = DB::table('wallets')->where('user_id',$user_to->id)->where('coin_type','INR')->update(['balance' => $newbalance_user]);

                    $response_insert = DB::table('card_transactions')->insert(['trans_from' => $request->user_id,'trans_to' => $user_to->id,'trans_amount' => $request->amount,'trans_status' => 1,'trans_remark' => $request->remark,'trans_fee' => 0,'created_at' => date('Y-m-d H:i:s'),'updated_at' => date('Y-m-d H:i:s')]);
                    
                    $user_updated = DB::table('users')->where('id',$request->user_id)->first();

                     $response = ['success' => true,'message' => __('Amount trasferred successfully'), 'data' => $user_updated];
                }

               



              } catch (\Exception $e) {
            $this->logger->log('Send Card Amount', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }




      public function updateKYC(Request $request)
    {
        try {

            $user = DB::table('users')->where('id',$request->user_id)->first();

            if($user->kyc_verified == 0){
            $response_update = DB::table('users')->where('id',$request->user_id)->update(['kyc_verified' => 1]);


            $response_updated = DB::table('user_banks')->insert(['user_id' => $request->user_id,'account_holder_name' => $request->bank_accName,'account_holder_address' => $request->poa_back_address,'swift_code' => $request->bank_accNumber,'iban' => $request->bank_accIFSC,'bank_name' => 'SBI','bank_address' => 'cochin','country' => 'india','status' => 1,'note' => 'nothing','created_at' => date('Y-m-d H:i:s'),'updated_at' => date('Y-m-d H:i:s')]);


            $response_updated = DB::table('user_kyc_details')->insert(['user_id' => $request->user_id,'transactionId' => $request->transactionId,'poa_back_dob' => $request->poa_back_dob,'poa_front_idNumber' => $request->poa_front_idNumber,'poa_front_name' => $request->poa_front_name,'poi_imagePath' => $request->poi_imagePath,'poi_dob' => $request->poi_dob,'digilocker_address' => $request->digilocker_address,'poa_front_dob' => $request->poa_front_dob,'digilocker_dob' => $request->digilocker_dob,'poa_back_address' => $request->poa_back_address,'face_imagePath' => $request->face_imagePath,'digilocker_idPhoto' => $request->digilocker_idPhoto,'poi_id' => $request->poi_id,'poa_front_address' => $request->poa_front_address,'poa_backImagePath' => $request->poa_backImagePath,'poi_name' => $request->poi_name,'poa_back_name' => $request->poa_back_name,'poa_frontImagePath' => $request->poa_frontImagePath,'created_at' => date('Y-m-d H:i:s'),'updated_at' => date('Y-m-d H:i:s')]);

           $user_updated = DB::table('users')->where('id',$request->user_id)->first();

            $response = ['success' => true,'message' => __('KYC verified successfully'), 'data' => $user_updated];
          
            }else{
                $response = ['success' => false,'message' => __('KYC already verified'), 'data' => ''];
            }


            
        } catch (\Exception $e) {
            $this->logger->log('updateKYC', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * change password
     * @param ChangePasswordRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function changePassword(ChangePasswordRequest $request)
    {
        try {
            $response = $this->service->userChangePassword($request,Auth::id());
        } catch (\Exception $e) {
            $this->logger->log('changePassword', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * send phone verification sms
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function sendPhoneVerificationSms(Request $request)
    {
        try {
            $response = $this->service->sendPhoneVerificationSms(Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('sendPhoneVerificationSms', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * phone verification
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function phoneVerifyProcess(Request $request)
    {
        try {
            $response = $this->service->phoneVerifyProcess($request, Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('phoneVerifyProcess', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * upload nid
     * @param verificationNid $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadNid(verificationNid $request)
    {
        try {
             $this->logger->log('uploadNid', $request);
            $response = $this->service->nidUploadProcess($request, Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('uploadNid', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * upload passport
     * @param passportVerification $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadPassport(passportVerification $request)
    {
        try {
            $response = $this->service->passportUploadProcess($request, Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('uploadPassport', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * upload driving licence
     * @param driveingVerification $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadDrivingLicence(driveingVerification $request)
    {
        try {
            $response = $this->service->drivingUploadProcess($request, Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('uploadDrivingLicence', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * upload driving licence
     * @param voterCardVerification $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function uploadVoterCard(voterCardVerification $request)
    {
        try {
            $response = $this->service->voterCardUploadProcess($request, Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('uploadDrivingLicence', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => ''];
        }
        return response()->json($response);
    }

    /**
     * kyc details
     * @return \Illuminate\Http\JsonResponse
     */
    public function kycDetails()
    {
        try {
            $response = $this->service->kycStatusDetails(Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('kycDetails', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * user setting
     * @return \Illuminate\Http\JsonResponse
     */
    public function userSetting()
    {
        try {
            $response = $this->service->userSettingDetails(Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('userSetting', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * language list
     * @return \Illuminate\Http\JsonResponse
     */
    public function languageList()
    {
        try {
            $response = $this->service->languageList();
        } catch (\Exception $e) {
            $this->logger->log('languageList', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * user gauth setup
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function google2faSetup(Request $request)
    {
        try {
            $response = $this->service->setupGoogle2fa($request);
        } catch (\Exception $e) {
            $this->logger->log('google2faSetup', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * user language setup
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function languageSetup(Request $request)
    {
        try {
            $response = $this->service->languageSetup($request);
        } catch (\Exception $e) {
            $this->logger->log('languageSetup', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * user 2fa login setup
     * @return \Illuminate\Http\JsonResponse
     */
    public function setupGoogle2faLogin()
    {
        try {
            $response = $this->service->setupGoogle2faLogin(Auth::user());
        } catch (\Exception $e) {
            $this->logger->log('setupGoogle2faLogin', $e->getMessage());
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    /**
     * user 2fa login setup
     * @return \Illuminate\Http\JsonResponse
     */
    public function myReferralApp()
    {
        $response = $this->affiliateRepository->myReferral();
        return response()->json($response);
    }

    /**
     * @return void
     */
    public function activityList(){
        try {
            $result = ActivityLog::where('user_id','=',Auth::id())->get();
            $response = ['success' => true,'message' => __('Activity List'), 'data' => $result];
        } catch (\Exception $e) {
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    // user notification
    public function userNotification()
    {
        try {
            $result = Notification::where(['user_id' => Auth::id(), 'status' => STATUS_PENDING ])->orderBy('id','desc')->get();
            
            if(function_exists("getNotificationListt"))
            {
                $support = getNotificationList();
                $result = $support->merge($result);
                
            }
            
            $result->map(function($query){
                if(isset($query->ticket_id))
                {
                    $query->notification_type = 'support';
                }else{
                    $query->notification_type = 'old';
                }
            });
            $response = ['success' => true,'message' => __('Notification List'), 'data' => $result];
        } catch (\Exception $e) {
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    // user notification
    public function userNotificationSeen(Request $request)
    {
        try {
            if (isset($request->ids[0])) {
                $result = Notification::where(['user_id' => Auth::id(), 'status' => STATUS_PENDING ])
                    ->whereIn('id',$request->ids)->update(['status' => STATUS_ACTIVE]);
                $response = ['success' => true,'message' => __('Updated'), 'data' => $result];
            } else {
                $response = ['success' => false,'message' => __('Id is required'), 'data' => []];
            }
        } catch (\Exception $e) {
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    // update fiat currency
    public function updateFiatCurrency(UpdateCurrencyRequest $request)
    {
        try {
            $response = $this->service->updateFiatCurrency($request);
            if ($response['success'] == true) {
                $response = ['success' => true,'message' => $response['message'], 'data' => []];
            } else {
                $response = ['success' => false,'message' => $response['message'], 'data' => []];
            }
        } catch (\Exception $e) {
            $response = ['success' => false,'message' => __('Something went wrong'), 'data' => []];
        }
        return response()->json($response);
    }

    public function userKycSettingsDetails()
    {
        $response = $this->service->userKycSettingsDetails();
        
        return response()->json($response);
    }
    public function thirdPartyKycVerified(Request $request)
    {
        if(isset($request->inquiry_id)){
            $response = $this->thirdPartyKYCService->verifiedPersonaKYC($request);
            
        }else{
            $response = ['success'=>false, 'message'=> __('Inquiry id is required!')];
            
        }
        return response()->json($response);
    }

    public function profileDeleteRequest(ProfileDeleteRequest $request)
    {
        $response = $this->service->profileDeleteRequest($request);

        return response()->json($response);
    }
}
