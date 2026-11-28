import crypto from 'node:crypto';

/**
 * Verify BaniHub Outbound Webhook Signature (`X-BaniHub-Signature-V2: t=<unix>,v1=<hex>`).
 */
export function verifyBaniHubWebhookSignature(
  rawBody,
  signatureHeader,
  webhookSecret,
  toleranceSeconds = 300
) {
  if (!signatureHeader || !webhookSecret) return false;

  const parts = {};
  for (const segment of String(signatureHeader).split(',')) {
    const [k, v] = segment.trim().split('=');
    if (k && v) parts[k] = v;
  }

  if (!parts.t || !parts.v1 || !/^\d+$/.test(parts.t)) {
    return false;
  }

  const timestamp = Number(parts.t);
  const now = Math.floor(Date.now() / 1000);
  if (Math.abs(now - timestamp) > toleranceSeconds) {
    return false;
  }

  const expected = crypto
    .createHmac('sha256', webhookSecret)
    .update(`${timestamp}.${rawBody}`)
    .digest('hex');

  const expectedBuf = Buffer.from(expected, 'utf8');
  const actualBuf = Buffer.from(parts.v1, 'utf8');

  return (
    expectedBuf.length === actualBuf.length &&
    crypto.timingSafeEqual(expectedBuf, actualBuf)
  );
}
