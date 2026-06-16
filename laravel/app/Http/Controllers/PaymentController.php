<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PaymentController extends Controller
{
    private static array $payments = [
        1 => [
            'id' => 1,
            'amount' => 1500,
            'currency' => 'UAH',
            'status' => 'pending',
            'method' => 'card',
            'description' => 'Payment for order #1001'
        ],
        2 => [
            'id' => 2,
            'amount' => 2500,
            'currency' => 'UAH',
            'status' => 'paid',
            'method' => 'cash',
            'description' => 'Payment for order #1002'
        ],
        3 => [
            'id' => 3,
            'amount' => 3200,
            'currency' => 'USD',
            'status' => 'pending',
            'method' => 'card',
            'description' => 'Payment for order #1003'
        ],
        4 => [
            'id' => 4,
            'amount' => 780,
            'currency' => 'UAH',
            'status' => 'failed',
            'method' => 'bank_transfer',
            'description' => 'Payment for order #1004'
        ],
        5 => [
            'id' => 5,
            'amount' => 4500,
            'currency' => 'EUR',
            'status' => 'paid',
            'method' => 'paypal',
            'description' => 'Payment for order #1005'
        ],
    ];

    public function index()
    {
        return response()->json(array_values(self::$payments));
    }

    public function show($id)
    {
        if (!isset(self::$payments[$id])) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        return response()->json(self::$payments[$id]);
    }

    public function store(Request $request)
    {
        $id = count(self::$payments) + 1;

        $payment = [
            'id' => $id,
            'amount' => $request->input('amount', 0),
            'currency' => $request->input('currency', 'UAH'),
            'status' => $request->input('status', 'pending'),
            'method' => $request->input('method', 'card'),
            'description' => $request->input('description', ''),
        ];

        self::$payments[$id] = $payment;

        return response()->json($payment, 201);
    }

    public function update(Request $request, $id)
    {
        if (!isset(self::$payments[$id])) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        self::$payments[$id] = array_merge(self::$payments[$id], $request->all());

        return response()->json(self::$payments[$id]);
    }

    public function destroy($id)
    {
        if (!isset(self::$payments[$id])) {
            return response()->json(['message' => 'Payment not found'], 404);
        }

        unset(self::$payments[$id]);

        return response()->json(['message' => 'Payment deleted']);
    }
}