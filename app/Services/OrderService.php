<?php

namespace App\Services;

use App\Models\CourierDelivery;
use App\Models\CreditPayment;
use App\Models\Delivery;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PickupDelivery;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    public function create(array $payload): Order
    {
        return DB::transaction(function () use ($payload): Order {
            $products = Product::query()
                ->whereIn('id', collect($payload['items'])->pluck('product_id'))
                ->get()
                ->keyBy('id');

            $orderItemsData = [];
            $totalAmount = 0;

            foreach ($payload['items'] as $item) {
                $product = $products->get($item['product_id']);

                if (!$product) {
                    throw ValidationException::withMessages([
                        'items' => ["Product {$item['product_id']} not found."],
                    ]);
                }

                $lineTotal = $product->price * $item['quantity'];
                $totalAmount += $lineTotal;

                $orderItemsData[] = [
                    'product_id' => $product->id,
                    'quantity' => $item['quantity'],
                    'unit_price' => $product->price,
                    'total_price' => $lineTotal,
                ];
            }

            $order = Order::query()->create([
                'user_id' => $payload['user_id'],
                'phone' => $payload['phone'],
                'email' => $payload['email'],
                'total_amount' => $totalAmount,
                'status' => 'new',
            ]);

            $order->items()->createMany($orderItemsData);

            $this->createDelivery($order->id, $payload['delivery']);
            $this->createPayment($order->id, $payload['payment']);

            return $order->load([
                'items',
                'delivery.pickupDelivery',
                'delivery.courierDelivery',
                'payment.creditPayment',
            ]);
        });
    }

    private function createDelivery(int $orderId, array $deliveryData): Delivery
    {
        $delivery = Delivery::query()->create([
            'order_id' => $orderId,
            'type' => $deliveryData['type'],
        ]);

        if ($deliveryData['type'] === 'pickup') {
            PickupDelivery::query()->create([
                'delivery_id' => $delivery->id,
                'pickup_point_id' => $deliveryData['pickup_point_id'],
            ]);
        }

        if ($deliveryData['type'] === 'courier') {
            CourierDelivery::query()->create([
                'delivery_id' => $delivery->id,
                'city' => $deliveryData['city'],
                'street' => $deliveryData['street'],
                'house' => $deliveryData['house'],
                'apartment' => $deliveryData['apartment'] ?? null,
            ]);
        }

        return $delivery;
    }

    private function createPayment(int $orderId, array $paymentData): Payment
    {
        $payment = Payment::query()->create([
            'order_id' => $orderId,
            'type' => $paymentData['type'],
        ]);

        if ($paymentData['type'] === 'credit') {
            CreditPayment::query()->create([
                'payment_id' => $payment->id,
                'provider_name' => $paymentData['provider_name'],
                'term_months' => $paymentData['term_months'],
            ]);
        }

        return $payment;
    }
}
