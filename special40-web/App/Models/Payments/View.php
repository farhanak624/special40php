<?php

namespace App\Models\Payments;

use Exception;
use Library\Tools\JWTWrapper;

class View extends \Library\Base\MongoDB\View
{
    public function __construct()
    {
        $this->config = new Config();
    }
    public function getAll(string $filter = "{}", string $search = '{}', string $sort = '{}', string $limit = "", string $page = '1', array $projection = []): array
    {
        $result = parent::getAll(filter: $filter, search: $search, sort: $sort, limit: $limit, page: $page, projection: $projection);
        $orderIDArray = array_column($result['data'], 'order_id');
        $orderIDArray = array_unique($orderIDArray);
        $orderIDArray = array_values($orderIDArray);
        $orderData = (new \App\Models\Orders\View())->getByCondition(condition: ['order_id' => ['$in' => $orderIDArray]], projection: ['zoho_invoice_number' => 1, 'grand_total' => 1, 'order_id' => 1]);
        foreach ($result['data'] as $index => $transaction) {
            $order = array_filter($orderData, function ($order) use ($transaction) {
                return $order['order_id'] == $transaction['order_id'];
            });
            $order = array_values($order);
            if (empty($order)) {
                continue;
            }
            $result['data'][$index]['total_bill'] = $order[0]['grand_total'];
            $result['data'][$index]['zoho_invoice_number'] = $order[0]['zoho_invoice_number'] ?? "";
        }
        return $result;
    }

    /**
     * @throws Exception
     */
    public function getByCustomer(string $orderID): array
    {
        $customer = JWTWrapper::getPayload()['id'];
        $condition = [
            'customer' => $customer,
            'order_id' => $orderID
        ];
        return parent::getByCondition($condition);

    }
}