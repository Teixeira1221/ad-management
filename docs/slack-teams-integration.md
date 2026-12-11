# Slack & MS Teams Integration Specifications

This document outlines the JSON webhook payloads sent to external communication platforms for system alerts.

## 1. Slack Webhook Payloads

Slack notifications utilize an incoming webhook format. The payload is sent as `application/json` via a POST request.

- **Endpoint URL Config**: Defined via the `SLACK_WEBHOOK_URL` key in the environment configuration `.env` file.

### Example Payload: Campaign Submitted Alert

```json
{
  "text": "Campaign 'Spring Sale 2026' status updated to submitted\nThe campaign code CAMP-SPRING26 has been transitioned from 'draft' to 'submitted'.\n\nView details: http://localhost:8080/campaign/view?id=12"
}
```

---

## 2. Microsoft Teams Webhook Payloads

Teams alerts are formatted as MessageCards, sent via incoming connectors.

- **Endpoint URL Config**: Defined via the `TEAMS_WEBHOOK_URL` key in the environment configuration `.env` file.

### Example Payload: Campaign Submitted Alert

```json
{
  "@type": "MessageCard",
  "@context": "http://schema.org/extensions",
  "themeColor": "0076D7",
  "summary": "Campaign 'Spring Sale 2026' status updated to submitted",
  "sections": [
    {
      "activityTitle": "Campaign 'Spring Sale 2026' status updated to submitted",
      "activitySubtitle": "Ad Manager Integration Alert",
      "text": "The campaign code CAMP-SPRING26 has been transitioned from 'draft' to 'submitted'.<br/><br/>View details: http://localhost:8080/campaign/view?id=12"
    }
  ]
}
```

---

## 3. Asynchronous Dispatch Implementation

All webhook dispatches are executed inside `common/services/NotificationService.php` via custom curl requests with short timeouts (3 seconds) to ensure that the user request cycle remains fast even if external servers respond slowly.
