<?php

use Blase\PeselInfoPlugin\PeselLog;

$args = [
    'module' => 'customerssncheck'
];
$sysLog = SYSLOG::getInstance();
$logs = $sysLog->GetTransactions($args) ?? [];

$total = count($logs);
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
$page = ($page < 1) ? 1 : $page;
$perPage = 100;
$offset = ($page - 1) * $perPage;

$pagination = LMSPaginationFactory::getPagination(
    $page,
    $total,
    $perPage,
    ConfigHelper::checkConfig('phpui.short_pagescroller')
);

$logs = array_slice($logs, $offset, $perPage);

foreach ($logs as &$log) {
    $sysLog->DecodeTransaction($log);
}

/* header('Content-Type: text/plain'); */
/* var_dump($logs[0]); */
/* die; */

$logs = array_map(fn (array $data) => PeselLog::fromTransactionLog($data), $logs);
array_map(fn (PeselLog $l) => $l->fetchCustomerData(), $logs);

$layout['pagetitle'] = 'Pesel - Lista logów weryfikacji PESEL';
$SMARTY->assign('pagination', $pagination);
$SMARTY->assign('peselInfoLogs', $logs);
$SMARTY->display('pesel_info_logs.html');
