# Email Templates Configuration

This catalog documents all email notifications sent by the system, including triggers, database settings keys, and default subjects.

## 1. Notification Reference List

| Notification Type Key | Trigger Event | Primary Recipient | Default Subject Line |
|:---|:---|:---|:---|
| `user_registered` | New client company sign up | System Administrators | `New Company Account Registered: {company_name}` |
| `company_active` | Administrator approves company | Registered Client (Creator) | `Your Ad Asset Portal Account is Active!` |
| `company_rejected` | Administrator rejects company | Registered Client (Creator) | `Company Account Application Rejected` |
| `company_info_requested` | Admin asks for clarification | Registered Client (Creator) | `Action Required: More Information Requested for {company_name}` |
| `campaign_submitted` | Client submits campaign for review | Review Administrators | `Campaign Submitted: {campaign_name}` |
| `campaign_in_review` | Administrator begins campaign audit | Campaign Creator (Client) | `Campaign {campaign_name} is now Under Review` |
| `campaign_approved` | Campaign approved / synced with GAM | Campaign Creator (Client) | `Campaign Approved: {campaign_name}` |
| `campaign_changes_requested` | Admin rejects assets, requests fix | Campaign Creator (Client) | `Changes Requested for Campaign: {campaign_name}` |
| `campaign_expired` | Campaign flight schedule end date reached | Campaign Creator & Admins | `Alert: Campaign {campaign_name} has Expired` |

---

## 2. Notification Dispatch Logic

*   **Database Sync**: When an email is triggered, a DB notification is also written to the `notifications` table for the corresponding user.
*   **Opt-out Settings**: Evaluates recipient preferences in `notification_settings` before queuing email delivery.
*   **Mailer Configuration**: Configured via the `mailer` component under `common/config/main.php` (utilizing SMTP transport settings in `.env`).
