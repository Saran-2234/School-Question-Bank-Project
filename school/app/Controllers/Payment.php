<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\PlanModel;
use App\Models\SubscriptionModel;
use App\Models\PaymentLogModel;
use App\Services\SubscriptionService;

class Payment extends BaseController
{
    protected $planModel;
    protected $subscriptionModel;
    protected $paymentLogModel;
    protected $subscriptionService;

    public function __construct()
    {
        $this->planModel = new PlanModel();
        $this->subscriptionModel = new SubscriptionModel();
        $this->paymentLogModel = new PaymentLogModel();
        $this->subscriptionService = new SubscriptionService();
    }

    /**
     * Show payment page
     */
    public function process()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login');
        }

        $schoolId = session()->get('school_id');
        
        // Get plan details from session or request
        $planId = session()->get('selected_plan_id') ?? $this->request->getGet('plan_id');
        $billingCycle = session()->get('selected_billing_cycle') ?? $this->request->getGet('billing_cycle', 'monthly');

        if (!$planId) {
            return redirect()->to('/subscription/plans');
        }

        $plan = $this->planModel->find($planId);
        if (!$plan) {
            return redirect()->to('/subscription/plans');
        }

        // Calculate amount
        $amount = ($billingCycle === 'yearly') ? $plan['price_yearly'] : $plan['price_monthly'];

        // If amount is 0, redirect to free activation
        if ($amount == 0) {
            return $this->activateFreePlan($schoolId, $plan, $billingCycle);
        }

        $data = [
            'title' => 'Complete Payment',
            'plan' => $plan,
            'amount' => $amount,
            'billing_cycle' => $billingCycle,
            'school_id' => $schoolId
        ];

        return view('payment/process', $data);
    }

    /**
     * Initialize payment with gateway
     */
    public function initiate()
    {
        if (!$this->request->isAJAX()) {
            return redirect()->to('/payment/process');
        }

        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Unauthorized'
            ]);
        }

        $schoolId = session()->get('school_id');
        $planId = $this->request->getPost('plan_id');
        $billingCycle = $this->request->getPost('billing_cycle', 'monthly');
        $paymentGateway = $this->request->getPost('payment_gateway', 'razorpay');

        // Validation
        if (!$planId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Plan ID is required'
            ]);
        }

        $plan = $this->planModel->find($planId);
        if (!$plan) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Invalid plan selected'
            ]);
        }

        // Calculate amount
        $amount = ($billingCycle === 'yearly') ? $plan['price_yearly'] : $plan['price_monthly'];

        // Create or get current subscription
        $subscription = $this->subscriptionModel->getCurrentSubscription($schoolId);
        if (!$subscription) {
            $subscriptionId = $this->subscriptionService->createSchoolSubscription($schoolId, $plan['name'], $billingCycle, false);
        } else {
            $subscriptionId = $subscription['id'];
        }

        if (!$subscriptionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to create subscription'
            ]);
        }

        // Generate transaction ID and create payment log
        $transactionId = $this->subscriptionService->processPayment($schoolId, $subscriptionId, $amount, $paymentGateway);

        if (!$transactionId) {
            return $this->response->setJSON([
                'success' => false,
                'message' => 'Failed to initialize payment'
            ]);
        }

        // Initialize payment with selected gateway
        $paymentData = $this->initializePaymentGateway($paymentGateway, $transactionId, $amount, $plan);

        if ($paymentData['success']) {
            return $this->response->setJSON([
                'success' => true,
                'transaction_id' => $transactionId,
                'payment_data' => $paymentData['data'],
                'gateway' => $paymentGateway
            ]);
        } else {
            return $this->response->setJSON([
                'success' => false,
                'message' => $paymentData['message']
            ]);
        }
    }

    /**
     * Handle payment success callback
     */
    public function success()
    {
        $transactionId = $this->request->getGet('transaction_id');
        $gatewayTransactionId = $this->request->getGet('gateway_transaction_id');
        $paymentGateway = $this->request->getGet('gateway', 'razorpay');

        if (!$transactionId) {
            return redirect()->to('/subscription/plans')->with('error', 'Invalid payment transaction');
        }

        // Verify payment with gateway
        $verificationResult = $this->verifyPaymentWithGateway($paymentGateway, $transactionId, $gatewayTransactionId);

        if ($verificationResult['success']) {
            // Complete payment and activate subscription
            $result = $this->subscriptionService->completePayment(
                $transactionId, 
                $gatewayTransactionId, 
                $verificationResult['gateway_response']
            );

            if ($result) {
                return redirect()->to('/subscription/current')->with('success', 'Payment successful! Your subscription is now active.');
            } else {
                return redirect()->to('/payment/process')->with('error', 'Payment verification failed. Please contact support.');
            }
        } else {
            // Handle failed payment
            $this->subscriptionService->failPayment($transactionId, $verificationResult['message'], $verificationResult['gateway_response']);
            return redirect()->to('/payment/process')->with('error', 'Payment failed: ' . $verificationResult['message']);
        }
    }

    /**
     * Handle payment failure callback
     */
    public function failure()
    {
        $transactionId = $this->request->getGet('transaction_id');
        $reason = $this->request->getGet('reason', 'Payment failed');

        if ($transactionId) {
            $this->subscriptionService->failPayment($transactionId, $reason);
        }

        return redirect()->to('/payment/process')->with('error', 'Payment failed. Please try again.');
    }

    /**
     * Handle payment gateway webhooks
     */
    public function webhook($gateway = 'razorpay')
    {
        // Get webhook payload
        $payload = $this->request->getJSON(true);
        
        if (!$payload) {
            return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid payload']);
        }

        // Process webhook based on gateway
        switch ($gateway) {
            case 'razorpay':
                return $this->handleRazorpayWebhook($payload);
            case 'stripe':
                return $this->handleStripeWebhook($payload);
            default:
                return $this->response->setStatusCode(400)->setJSON(['error' => 'Unsupported gateway']);
        }
    }

    /**
     * Get payment history for school
     */
    public function history()
    {
        // Check authentication
        if (!session()->get('logged_in') || session()->get('role') !== 'schooladmin') {
            return redirect()->to('/login');
        }

        $schoolId = session()->get('school_id');
        $payments = $this->paymentLogModel->getSchoolPaymentHistory($schoolId);

        $data = [
            'title' => 'Payment History',
            'payments' => $payments
        ];

        return view('payment/history', $data);
    }

    /**
     * Activate free plan without payment
     */
    private function activateFreePlan($schoolId, $plan, $billingCycle)
    {
        $subscriptionId = $this->subscriptionService->createSchoolSubscription($schoolId, $plan['name'], $billingCycle, true);
        
        if ($subscriptionId) {
            return redirect()->to('/subscription/current')->with('success', 'Free plan activated successfully!');
        } else {
            return redirect()->to('/subscription/plans')->with('error', 'Failed to activate free plan');
        }
    }

    /**
     * Initialize payment with selected gateway
     */
    private function initializePaymentGateway($gateway, $transactionId, $amount, $plan)
    {
        switch ($gateway) {
            case 'razorpay':
                return $this->initializeRazorpay($transactionId, $amount, $plan);
            case 'stripe':
                return $this->initializeStripe($transactionId, $amount, $plan);
            default:
                return ['success' => false, 'message' => 'Unsupported payment gateway'];
        }
    }

    /**
     * Initialize Razorpay payment
     */
    private function initializeRazorpay($transactionId, $amount, $plan)
    {
        // This is a placeholder - you'll need to implement actual Razorpay integration
        return [
            'success' => true,
            'data' => [
                'key' => env('RAZORPAY_KEY_ID', 'test_key'),
                'amount' => $amount * 100, // Razorpay expects amount in paise
                'currency' => 'INR',
                'order_id' => $transactionId,
                'name' => 'School Question Bank',
                'description' => $plan['display_name'] . ' Plan',
                'prefill' => [
                    'name' => session()->get('school_name'),
                    'email' => session()->get('email')
                ]
            ]
        ];
    }

    /**
     * Initialize Stripe payment
     */
    private function initializeStripe($transactionId, $amount, $plan)
    {
        // This is a placeholder - you'll need to implement actual Stripe integration
        return [
            'success' => true,
            'data' => [
                'public_key' => env('STRIPE_PUBLIC_KEY', 'pk_test_'),
                'amount' => $amount,
                'currency' => 'inr',
                'transaction_id' => $transactionId,
                'description' => $plan['display_name'] . ' Plan'
            ]
        ];
    }

    /**
     * Verify payment with gateway
     */
    private function verifyPaymentWithGateway($gateway, $transactionId, $gatewayTransactionId)
    {
        switch ($gateway) {
            case 'razorpay':
                return $this->verifyRazorpayPayment($transactionId, $gatewayTransactionId);
            case 'stripe':
                return $this->verifyStripePayment($transactionId, $gatewayTransactionId);
            default:
                return ['success' => false, 'message' => 'Unsupported gateway'];
        }
    }

    /**
     * Verify Razorpay payment
     */
    private function verifyRazorpayPayment($transactionId, $gatewayTransactionId)
    {
        // Placeholder - implement actual Razorpay verification
        return [
            'success' => true,
            'gateway_response' => ['status' => 'captured', 'payment_id' => $gatewayTransactionId]
        ];
    }

    /**
     * Verify Stripe payment
     */
    private function verifyStripePayment($transactionId, $gatewayTransactionId)
    {
        // Placeholder - implement actual Stripe verification
        return [
            'success' => true,
            'gateway_response' => ['status' => 'succeeded', 'payment_intent' => $gatewayTransactionId]
        ];
    }

    /**
     * Handle Razorpay webhook
     */
    private function handleRazorpayWebhook($payload)
    {
        // Placeholder - implement actual Razorpay webhook handling
        return $this->response->setJSON(['status' => 'ok']);
    }

    /**
     * Handle Stripe webhook
     */
    private function handleStripeWebhook($payload)
    {
        // Placeholder - implement actual Stripe webhook handling
        return $this->response->setJSON(['status' => 'ok']);
    }
}
