/**
 * Lightweight BaniHub Email API v1 Client for Node.js 18+ (Zero dependencies).
 */
export class BaniHubClient {
  constructor(apiKey, baseUrl = 'https://api.banihub.com/api/v1') {
    if (!apiKey) {
      throw new Error('BaniHub API key is required.');
    }
    this.apiKey = String(apiKey).trim();
    this.baseUrl = String(baseUrl).replace(/\/+$/, '');
  }

  async sendEmail(payload, idempotencyKey = null) {
    const headers = {};
    if (idempotencyKey) {
      headers['Idempotency-Key'] = String(idempotencyKey).trim();
    }
    return this.#request('POST', '/emails/send', payload, headers);
  }

  async getStats() {
    return this.#request('GET', '/stats');
  }

  async getTemplates() {
    return this.#request('GET', '/templates');
  }

  async #request(method, path, body = null, extraHeaders = {}) {
    const response = await fetch(`${this.baseUrl}${path}`, {
      method,
      headers: {
        Authorization: `Bearer ${this.apiKey}`,
        Accept: 'application/json',
        'Content-Type': 'application/json',
        ...extraHeaders,
      },
      body: body ? JSON.stringify(body) : undefined,
    });

    const data = await response.json().catch(() => ({}));
    return {
      ok: response.ok,
      status: response.status,
      data,
    };
  }
}
