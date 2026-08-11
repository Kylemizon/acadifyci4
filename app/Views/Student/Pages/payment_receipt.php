<?php
$receipt = $receipt ?? [];
$student = $student ?? null;

$studentName = trim((string) (($student['first_name'] ?? '') . ' ' . ($student['last_name'] ?? '')));
$gradeSection = trim((string) (($student['grade_name'] ?? '') . ' - ' . ($student['section_name'] ?? '')), ' -');
$purpose = explode(' - ', (string) ($receipt['notes'] ?? ''), 2)[0] ?: 'Billing Payment';
$transactionNo = 'TXN-' . str_pad((string) ($receipt['transaction_id'] ?? 0), 6, '0', STR_PAD_LEFT);
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Receipt <?= esc($transactionNo) ?></title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="<?= base_url('assets/') ?>css/fonts.min.css">
  <style>
    * { box-sizing: border-box; }
    body { font-family: 'Segoe UI', Arial, sans-serif; color: #1f2937; margin: 0; padding: 2rem; background: #f4f7fa; }
    .receipt { max-width: 560px; margin: 0 auto; background: #fff; border: 1px dashed #023047; border-radius: 14px; padding: 2rem 2.2rem; box-shadow: 0 10px 30px rgba(2, 48, 71, 0.08); }
    .receipt-header { text-align: center; border-bottom: 3px solid #023047; padding-bottom: 1rem; margin-bottom: 1.2rem; }
    .receipt-header h1 { font-size: 1.15rem; color: #023047; margin: 0; }
    .receipt-header p { margin: 0.2rem 0 0; color: #5f7d90; font-size: 0.82rem; }
    .receipt-or { text-align: center; margin-bottom: 1.4rem; }
    .receipt-or .label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.06em; color: #5f7d90; }
    .receipt-or .value { font-size: 1.4rem; font-weight: 800; color: #023047; font-variant-numeric: tabular-nums; }
    .receipt-row { display: flex; justify-content: space-between; padding: 0.5rem 0; border-bottom: 1px dotted #dbe6ee; font-size: 0.9rem; }
    .receipt-row span:first-child { color: #5f7d90; }
    .receipt-row span:last-child { font-weight: 600; color: #023047; }
    .receipt-amount { text-align: center; margin: 1.4rem 0; }
    .receipt-amount .value { font-size: 2rem; font-weight: 800; color: #15803d; }
    .print-actions { max-width: 560px; margin: 0 auto 1rem; text-align: right; }
    .print-actions button { background: #023047; color: #fff; border: none; border-radius: 8px; padding: 0.55rem 1.1rem; font-weight: 600; cursor: pointer; }
    .paid-stamp { display: inline-block; border: 3px solid #15803d; color: #15803d; font-weight: 800; padding: 0.2rem 0.8rem; border-radius: 8px; transform: rotate(-6deg); font-size: 0.9rem; letter-spacing: 0.08em; }
    @media print {
      body { background: #fff; padding: 0; }
      .print-actions { display: none; }
      .receipt { box-shadow: none; max-width: 100%; }
    }
  </style>
</head>
<body>
  <div class="print-actions"><button type="button" onclick="window.print()"><i class="fas fa-print"></i> Print / Save as PDF</button></div>
  <div class="receipt">
    <div class="receipt-header">
      <h1>Acadify School</h1>
      <p>Payment Receipt</p>
    </div>
    <div class="receipt-or">
      <div class="label">Transaction No.</div>
      <div class="value"><?= esc($transactionNo) ?></div>
    </div>

    <div class="receipt-row"><span>Date Paid</span><span><?= esc((string) ($receipt['payment_date'] ?? 'None')) ?></span></div>
    <div class="receipt-row"><span>Received From</span><span><?= esc($studentName ?: 'None') ?></span></div>
    <div class="receipt-row"><span>Grade &amp; Section</span><span><?= esc($gradeSection ?: 'None') ?></span></div>
    <div class="receipt-row"><span>School Year</span><span><?= esc((string) ($receipt['school_year'] ?? 'None')) ?></span></div>
    <div class="receipt-row"><span>Payment For</span><span><?= esc($purpose) ?></span></div>
    <div class="receipt-row"><span>Payment Method</span><span><?= esc((string) ($receipt['payment_method'] ?? 'Cash')) ?></span></div>

    <div class="receipt-amount">
      <div class="value">&#8369;<?= esc(number_format((float) ($receipt['amount'] ?? 0), 2)) ?></div>
      <span class="paid-stamp">PAID</span>
    </div>

    <p style="text-align:center;color:#5f7d90;font-size:0.78rem;">This is a system-generated receipt from the Acadify Payment &amp; Billing portal.</p>
  </div>
</body>
</html>
