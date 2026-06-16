<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;

class PaymentController extends AbstractController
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

    public function index(): JsonResponse
    {
        return $this->json(array_values(self::$payments));
    }

    public function show(int $id): JsonResponse
    {
        if (!isset(self::$payments[$id])) {
            return $this->json(['message' => 'Payment not found'], 404);
        }

        return $this->json(self::$payments[$id]);
    }

    public function store(Request $request): JsonResponse
    {
        $data = json_decode($request->getContent(), true) ?? [];

        $id = count(self::$payments) + 1;

        $payment = [
            'id' => $id,
            'amount' => $data['amount'] ?? 0,
            'currency' => $data['currency'] ?? 'UAH',
            'status' => $data['status'] ?? 'pending',
            'method' => $data['method'] ?? 'card',
            'description' => $data['description'] ?? '',
        ];

        self::$payments[$id] = $payment;

        return $this->json($payment, 201);
    }

    public function update(int $id, Request $request): JsonResponse
    {
        if (!isset(self::$payments[$id])) {
            return $this->json(['message' => 'Payment not found'], 404);
        }

        $data = json_decode($request->getContent(), true) ?? [];

        self::$payments[$id] = array_merge(self::$payments[$id], $data);

        return $this->json(self::$payments[$id]);
    }

    public function delete(int $id): JsonResponse
    {
        if (!isset(self::$payments[$id])) {
            return $this->json(['message' => 'Payment not found'], 404);
        }

        unset(self::$payments[$id]);

        return $this->json(['message' => 'Payment deleted']);
    }
}