# Campaign Status & Approval State Machine

This document details the campaign and account state transition models, illustrating who has permission to trigger actions.

## 1. Campaign Status Machine

```mermaid
stateDiagram-v2
    [*] --> draft : Client Creates
    draft --> submitted : Client Submits (Ready)
    submitted --> in_review : Admin Starts Review
    in_review --> approved : Admin Approves (Syncs to GAM)
    in_review --> changes_requested : Admin Requests Fixes
    changes_requested --> submitted : Client Edits & Submits
    approved --> live : Flight Start Date Reached (Cron)
    live --> completed : Flight End Date Reached (Cron)
    live --> paused : Client/Admin Pauses
    paused --> live : Resume Campaign
    approved --> expired : Expired (Cron)
    draft --> cancelled : Client Cancels
    submitted --> cancelled : Client Cancels
    changes_requested --> cancelled : Client Cancels
    expired --> archived : Superadmin Archives
    cancelled --> archived : Superadmin Archives
```

---

## 2. Company & Account Approval Lifecycle

```mermaid
stateDiagram-v2
    [*] --> pending : Client Sign-Up
    pending --> active : Admin Approves (Users Activated)
    pending --> rejected : Admin Rejects (Access Denied)
    pending --> info_requested : Admin Requests Info (Message Thread)
    info_requested --> pending : Client Replies
    rejected --> pending : Admin Reopens
    active --> rejected : Admin Revokes
```

---

## 3. Role and Permission Transition Matrix

| Action | Allowed Roles | Enforced Class/Method |
|:---|:---|:---|
| **Create Campaign Draft** | Client, Admin, Superadmin | `CampaignController::actionCreate` |
| **Submit Campaign** | Client (Creator), Admin, Superadmin | `CampaignService::transitionCampaignStatus` |
| **Start Campaign Review** | Admin, Superadmin | `CampaignService::transitionCampaignStatus` |
| **Approve / Sync Campaign** | Admin, Superadmin | `CampaignService::transitionCampaignStatus` |
| **Request Asset Changes** | Admin, Superadmin | `CampaignService::transitionCampaignStatus` |
| **Archive Campaign** | Superadmin | `CampaignService::transitionCampaignStatus` |
| **Approve Client Company** | Admin, Superadmin | `UserService::transitionCompanyStatus` |
| **Request Company Info** | Admin, Superadmin | `UserService::transitionCompanyStatus` |
