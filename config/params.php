<?php
/**
 * Finance module for HiPanel
 *
 * @link      https://github.com/hiqdev/hipanel-module-finance
 * @package   hipanel-module-finance
 * @license   BSD-3-Clause
 * @copyright Copyright (c) 2015-2019, HiQDev (http://hiqdev.com/)
 */

return [
    'module.finance.bill.detalization.allowed' => true,
    'module.finance.merchant.pay.cashew.only' => null,
    'module.finance.plan.required.additional.rights' => null,
    'module.finance.bill.service.email' => null,
    'module.finance.installment-plan.enabled' => null,
    // Show document preview and generation in the purse documents box.
    'module.finance.document.generation.enabled' => true,

    'module.finance.bill.import' => [
        'requisite.types' => null,
        'client.substrings' => [],
    ],
    'module.finance.bill.types' => [
        'deprecated.types' => [],
    ]
];
