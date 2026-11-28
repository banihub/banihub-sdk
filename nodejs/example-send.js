import { BaniHubClient } from './banihub.js';

const client = new BaniHubClient(process.env.BANIHUB_API_KEY || 'YOUR_BANIHUB_API_KEY');

const res = await client.sendEmail(
  {
    from_email: 'noreply@yourdomain.com',
    to_email: 'customer@example.com',
    subject: 'Order #1042 Confirmed',
    html_body: '<p>Hi {{name}}, your order has been confirmed.</p>',
    substitutions: { '{{name}}': 'Karim' },
    opt_in_confirmed: true,
    categories: ['order-confirmation'],
  },
  'order-1042-confirm'
);

console.log(`HTTP ${res.status}`, res.data);
