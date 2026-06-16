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