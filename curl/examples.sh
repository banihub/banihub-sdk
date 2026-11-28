#!/usr/bin/env bash
# BaniHub Email API v1 cURL Examples

API_KEY="YOUR_BANIHUB_API_KEY"

# 1. Send a transactional email with Idempotency-Key
curl -X POST "https://api.banihub.com/api/v1/emails/send" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Content-Type: application/json" \
  -H "Idempotency-Key: order-1042-receipt" \
  -d '{
    "from_email": "noreply@yourdomain.com",
    "to_email": "customer@example.com",
    "subject": "Order #1042 Receipt",
    "html_body": "<p>Thank you for your purchase!</p>",
    "opt_in_confirmed": true
  }'

# 2. Fetch workspace delivery stats
curl -X GET "https://api.banihub.com/api/v1/stats" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Accept: application/json"

# 3. List saved email templates
curl -X GET "https://api.banihub.com/api/v1/templates" \
  -H "Authorization: Bearer ${API_KEY}" \
  -H "Accept: application/json"
