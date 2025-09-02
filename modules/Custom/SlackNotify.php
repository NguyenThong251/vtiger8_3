<?php
// modules/Custom/SlackNotify.php

function notifySlack($entityData) {
  // Lấy data record
  $data = $entityData->getData();
  $module = $entityData->getModuleName();
  $recordId = $entityData->getId();

  // Một số field phổ biến (đổi theo module của bạn)
  $first  = $data['firstname'] ?? '';
  $last   = $data['lastname'] ?? '';
  $email  = $data['email'] ?? '';
  $phone  = $data['phone'] ?? ($data['mobile'] ?? '');
  $ownerId = $data['assigned_user_id'] ?? '';

  // Lấy owner name (user/role/group) gọn nhất
  include_once 'include/utils/utils.php';
  $ownerName = function_exists('getOwnerName') ? getOwnerName($ownerId) : (string)$ownerId;

  // Link mở record trong CRM
  include 'config.inc.php'; // có $site_URL
  $detailUrl = rtrim($site_URL, '/')."/index.php?module={$module}&view=Detail&record={$recordId}";

  // TODO: Đổi sang webhook thật của Slack
  $webhookUrl = 'https://hooks.slack.com/services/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';

  // Payload Slack (dùng blocks cho đẹp; có thể rút gọn chỉ dùng 'text')
  $payload = [
    'text' => "[{$module}] Record #{$recordId}", // fallback
    'blocks' => [
      [
        'type' => 'header',
        'text' => ['type' => 'plain_text', 'text' => "🔔 {$module} updated/created"]
      ],
      [
        'type' => 'section',
        'fields' => array_values(array_filter([
          $first.$last ? ['type' => 'mrkdwn', 'text' => "*Name:*\n{$first} {$last}"] : null,
          $email ? ['type' => 'mrkdwn', 'text' => "*Email:*\n{$email}"] : null,
          $phone ? ['type' => 'mrkdwn', 'text' => "*Phone:*\n{$phone}"] : null,
          $ownerName ? ['type' => 'mrkdwn', 'text' => "*Owner:*\n{$ownerName}"] : null,
        ]))
      ],
      [
        'type' => 'actions',
        'elements' => [[
          'type' => 'button',
          'text' => ['type' => 'plain_text', 'text' => 'Open in Vtiger'],
          'url'  => $detailUrl
        ]]
      ]
    ]
  ];

  $ch = curl_init($webhookUrl);
  curl_setopt_array($ch, [
    CURLOPT_POST => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_HTTPHEADER => ['Content-Type: application/json; charset=utf-8'],
    CURLOPT_POSTFIELDS => json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES),
    CURLOPT_TIMEOUT => 15,
  ]);
  $res  = curl_exec($ch);
  $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
  if ($res === false || $code >= 300) {
    error_log("Slack webhook failed ({$module}#{$recordId}): HTTP {$code} - ".curl_error($ch)." - payload=".substr(json_encode($payload),0,5000));
  }
  curl_close($ch);
}
