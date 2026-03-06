<?php

namespace Botble\PayPal\Http\Controllers;

use Botble\Base\Http\Controllers\BaseController;
use Botble\Base\Http\Responses\BaseHttpResponse;
use Botble\Payment\Supports\PaymentHelper;
use Botble\PayPal\Http\Requests\PayPalPaymentCallbackRequest;
use Botble\PayPal\Services\Gateways\PayPalPaymentService;

class PayPalController extends BaseController
{
    public function getCallback(
        PayPalPaymentCallbackRequest $request,
        PayPalPaymentService $payPalPaymentService,
        BaseHttpResponse $response
    ) {
        $status = $payPalPaymentService->getPaymentStatus($request);
// dd($status);
        if (! $status) {
            return $response
                ->setError()
                ->setNextUrl(PaymentHelper::getCancelURL())
                ->withInput()
                ->setMessage(__('Payment failed!'));
        }

        $payPalPaymentService->afterMakePayment($request->input());

        return $response
            ->setNextUrl(PaymentHelper::getRedirectURL())
            ->setMessage(__('Checkout successfully!'));
    }
    public function webcheckout(){
        $payment_session_id = $_GET['payment_session_id'];
        ob_start();
        ?>
       <!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Cashfree Checkout Integration</title>
        <script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
    </head>
    <body>
        
        <script>
            const cashfree = Cashfree({
                mode: "production",
            });
            
                let checkoutOptions = {
                    paymentSessionId: "<?= $payment_session_id; ?>",
                    redirectTarget: "_self",
                };
                cashfree.checkout(checkoutOptions);
            
        </script>
    </body>
</html> 
        <?php
        return ob_get_contents();
    }
}
