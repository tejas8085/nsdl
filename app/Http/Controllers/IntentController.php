<?php

namespace App\Http\Controllers;

use App\Services\NSDLApiService;

class IntentController extends Controller
{
    public function testIntent(NSDLApiService $nsdl)
    {
        $payload = [
            "payeeVPA" => "8600529640@kotak",
            "paymentMode" => "INTENT",
            "txnAmount" => "1",
            "channelId" => "WEBUSER",
            "txnNote" => "SchedulerTest",
            "clientRefId" => "AVJ" . rand(1000000000000000, 9999999999999999),
            "merchantType" => "AGGREGATE",
            "expiryTime" => "10",
            "mobilenumber" => "8600529640",
        ];

        $response = $nsdl->initiateIntent($payload);

        return response()->json([
            'status' => 'success',
            'data' => $response,
        ]);
    }
}
