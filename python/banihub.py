import os
from typing import Any, Dict, Optional
import requests


class BaniHubClient:
    """Lightweight BaniHub Email API v1 Python client."""

    def __init__(self, api_key: str, base_url: str = "https://api.banihub.com/api/v1", timeout: int = 15) -> None:
        self.api_key = api_key.strip()
        self.base_url = base_url.rstrip("/")
        self.timeout = timeout

    def _headers(self, extra: Optional[Dict[str, str]] = None) -> Dict[str, str]:
        headers = {
            "Authorization": f"Bearer {self.api_key}",
            "Accept": "application/json",
            "Content-Type": "application/json",
        }
        if extra:
            headers.update(extra)
        return headers

    def send_email(
        self,
        from_email: str,
        to_email: str,
        subject: str,
        html_body: str,
        opt_in_confirmed: bool = True,
        idempotency_key: Optional[str] = None,
        **extra_fields: Any,
    ) -> Dict[str, Any]:
        payload: Dict[str, Any] = {
            "from_email": from_email,
            "to_email": to_email,
            "subject": subject,
            "html_body": html_body,
            "opt_in_confirmed": opt_in_confirmed,
            **extra_fields,
        }
        extra_headers = {"Idempotency-Key": idempotency_key} if idempotency_key else None
        resp = requests.post(
            f"{self.base_url}/emails/send",
            json=payload,
            headers=self._headers(extra_headers),
            timeout=self.timeout,
        )
        return {"status": resp.status_code, "data": resp.json()}

    def get_stats(self) -> Dict[str, Any]:
        resp = requests.get(f"{self.base_url}/stats", headers=self._headers(), timeout=self.timeout)
        return {"status": resp.status_code, "data": resp.json()}

    def get_templates(self) -> Dict[str, Any]:
        resp = requests.get(f"{self.base_url}/templates", headers=self._headers(), timeout=self.timeout)
        return {"status": resp.status_code, "data": resp.json()}


if __name__ == "__main__":
    client = BaniHubClient(os.getenv("BANIHUB_API_KEY", "YOUR_BANIHUB_API_KEY"))
    result = client.send_email(
        from_email="noreply@yourdomain.com",
        to_email="customer@example.com",
        subject="Your Verification Code",
        html_body="<p>Your OTP code is <strong>123456</strong>.</p>",
        opt_in_confirmed=True,
        idempotency_key="otp-sample-001",
    )
    print(result)
