<?php

return [
    // Shown in the storefront header, emails and page titles.
    'name' => env('STORE_NAME', 'MDS Shop'),

    'tagline' => env('STORE_TAGLINE', 'Everything you need, delivered to your door.'),

    'support_phone' => env('STORE_SUPPORT_PHONE', ''),
    'support_email' => env('STORE_SUPPORT_EMAIL', ''),

    // Amounts in rupees.
    'shipping_fee' => (float) env('STORE_SHIPPING_FEE', 49),
    'free_shipping_minimum' => (float) env('STORE_FREE_SHIPPING_MINIMUM', 999),

    // Largest quantity of one product allowed in a single order.
    'max_quantity_per_item' => 10,
];
