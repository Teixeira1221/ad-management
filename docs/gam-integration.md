# Google Ad Manager (GAM) Integration Plan (Phase 2)

This document details the plan to synchronize approved campaigns and creatives from the Ad Portal to Google Ad Manager (GAM).

## 1. Mappings and Ad Unit Configurations

All approved campaign types from the database are mapped to standard GAM Creative sizes:

| Campaign Type | Size Label | Required Dimensions | GAM Placement |
|:---|:---|:---|:---|
| **MR** | Medium Rectangle | 300x250 px | Sidebar / In-article |
| **LB** | Leaderboard | 728x90 px | Top / Bottom Header |
| **NL** | Newsletter | 600x74 px | Newsletter inline placement |
| **HL** | Half Page | 300x600 px | Sticky sidebar / Half page |

---

## 2. API Authentication Flow

In Phase 2, authentication with the Google Ad Manager API will be managed using a Service Account file.

- **Required credentials** (stored in `.env.production`):
  ```env
  GAM_NETWORK_CODE=123456789
  GAM_APPLICATION_NAME="AdAssetPortal"
  GAM_JSON_KEY_FILE_PATH="/path/to/secured/google-service-account.json"
  ```
- **Authentication library**: Google Ads API PHP Client Library (`googleads/google-ads-php`).

---

## 3. Synchronization Pipeline & Status Flows

```mermaid
graph TD
    A[Campaign Approved in Portal] --> B[Queue Job Triggered]
    B --> C{Check if Line Item exists in GAM}
    C -- No --> D[Create Line Item in GAM]
    C -- Yes --> E[Update Line Item in GAM]
    D --> F[Upload Creative Assets to GAM]
    E --> F
    F --> G[Associate Creative with Line Item]
    G --> H[Mark Line Item status as Synced in Portal]
```

- **GAM Line Item**: Maps to a campaign. Holds targeting criteria, start/end dates, and creative associations.
- **GAM Creative**: Maps to `campaign_assets`. Created as ImageCreative or HTML5Creative depending on MIME type.
- **Synchronization logs**: Logged inside the `line_items` table (specifically `gam_line_item_id`, `status` ['synced', 'error'], and `error_message`).

---

## 4. UTM Parameter Integration

UTM parameters are defined at the asset level and appended to target destination URLs during synchronization:

- `utm_source`: Source of traffic (e.g. `ad-portal`).
- `utm_medium`: Ad medium (e.g. `display`).
- `utm_campaign`: Campaign code (`campaign_code`).
- `utm_content`: Asset dimension designation (e.g. `300x250`).
