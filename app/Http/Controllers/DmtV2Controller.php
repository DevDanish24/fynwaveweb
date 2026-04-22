<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\BillAvenueDmtService;

class DmtV2Controller extends Controller
{
    public function index()
    {
        return view('user.dmtv2.index');
    }
   public function checkSender(Request $request)
{
    // Step 1: Build XML
    $xmlData = "<dmtServiceRequest>
    <requestType>SenderDetails</requestType>
    <senderMobileNumber>{$request->senderMobileNumber}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
</dmtServiceRequest>";

//return $xmlData;
  $new= nl2br(htmlspecialchars($xmlData)); // Optional: makes output readable in HTML
    
    // Step 2: Send the XML to the external service
   return $response = BillAvenueDmtService::sendRequest($new);

    // Step 3: Return both request and response for debugging
   
}



    public function registerSender(Request $request)
    {
        $xml = <<<XML
<dmtServiceRequest>
    <requestType>SenderRegister</requestType>
    <senderMobileNumber>{$request->senderMobile}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
    <senderName>{$request->senderName}</senderName>
    <senderPin>{$request->senderPin}</senderPin>
    <skipVerification>{$request->skipVerification}</skipVerification>
    <aadharNumber>{$request->aadharNumber}</aadharNumber>
    <bioPid>{$request->bioPid}</bioPid>
    <bioType>{$request->bioType}</bioType>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }

    public function verifySender(Request $request)
    {
        $xml = <<<XML
<dmtServiceRequest>
    <requestType>VerifySender</requestType>
    <senderMobileNumber>{$request->senderMobile}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
    <otp>{$request->otp}</otp>
    <aadharNumber>{$request->aadharNumber}</aadharNumber>
    <bioPid>{$request->bioPid}</bioPid>
    <bioType>{$request->bioType}</bioType>
    <additionalRegData>{$request->additionalRegData}</additionalRegData>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }

    public function resendSenderOtp(Request $request)
    {
        $xml = <<<XML
<dmtServiceRequest>
    <requestType>ResendSenderOtp</requestType>
    <senderMobileNumber>{$request->senderMobile}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }

    public function addRecipient(Request $request)
    {
        $xml = <<<XML
<dmtServiceRequest>
    <requestType>RegRecipient</requestType>
    <senderMobileNumber>{$request->senderMobile}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
    <recipientName>{$request->recipientName}</recipientName>
    <recipientMobileNumber>{$request->recipientMobileNumber}</recipientMobileNumber>
    <bankCode>{$request->bankCode}</bankCode>
    <bankAccountNumber>{$request->bankAccountNumber}</bankAccountNumber>
    <ifsc>{$request->ifsc}</ifsc>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }

    public function deleteRecipient(Request $request)
    {
        $xml = <<<XML
<dmtServiceRequest>
    <requestType>DelRecipient</requestType>
    <senderMobileNumber>{$request->senderMobile}</senderMobileNumber>
    <txnType>{$request->txnType}</txnType>
    <bankId>{$request->bankId}</bankId>
    <recipientId>{$request->recipientId}</recipientId>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }

    public function getBankList(Request $request)
    {
        $txnType = $request->txnType ?? 'IMPS';

        $xml = <<<XML
<dmtServiceRequest>
    <requestType>BankList</requestType>
    <txnType>{$txnType}</txnType>
</dmtServiceRequest>
XML;
        return BillAvenueDmtService::sendRequest($xml);
    }
}

