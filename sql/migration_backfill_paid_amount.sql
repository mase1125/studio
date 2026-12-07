-- Backfill: paid orders with no received amount recorded.
-- Sets paid_amount = total_amount and fills paid_at only when missing.
-- Excludes refunded and orders that already have received amount.
-- Safe to re-run.

SELECT id, order_no, status, total_amount, paid_amount, paid_at
FROM orders
WHERE status = 'paid'
  AND (paid_amount IS NULL OR paid_amount <= 0)
  AND total_amount > 0;

UPDATE orders
SET paid_amount = total_amount,
    paid_at = COALESCE(NULLIF(paid_at, '0000-00-00 00:00:00'), updated_at, created_at, NOW())
WHERE status = 'paid'
  AND (paid_amount IS NULL OR paid_amount <= 0)
  AND total_amount > 0;

SELECT ROW_COUNT() AS backfilled_rows;
