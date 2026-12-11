# Ad Asset Portal (ad-management)

![PHP](https://img.shields.io/badge/PHP-8.2%2B-777BB4?logo=php&logoColor=white)
![Yii2](https://img.shields.io/badge/Yii-2.0-40B3D8)
![MySQL](https://img.shields.io/badge/MySQL-4479A1?logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/license-BSD--3-blue)

A web portal where **advertisers submit display-ad campaigns and creatives** and the publisher's team **reviews, approves and tracks them**, replacing email threads and spreadsheets.

Built by **Gabriel Teixeira** during his internship.

## Features

**Client area (advertisers)**
- Company sign-up, with an approval step by the administrators
- Campaign wizard with **autosave**, duplication and line items
- **Creative upload with strict validation**: dimensions per ad format (300×250, 728×90, 600×74, 300×600), size limits, real MIME detection with `finfo`, and EXIF metadata stripping
- Reuse of earlier assets, external asset URLs, and **UTM link builder**
- Download a campaign as **PDF** or all its creatives as a **ZIP** (generated in a background queue)

**Admin back office**
- Review queue with a **campaign state machine**: draft → submitted → in review → approved / changes requested → live → completed, with paused, expired and cancelled states ([diagram](docs/status-transitions.md))
- Processing checklist, status history, **audit log** and **CSV export**
- Company and user management with roles
- Ad format configuration (`asset_type_config`)

**Notifications**
- Email and in-app notifications for every status change, with per-user opt-out ([templates](docs/email-templates.md))
- Expiry alerts for campaigns about to end
- Slack / Microsoft Teams notifications ([details](docs/slack-teams-integration.md)) and a [Google Ad Manager integration plan](docs/gam-integration.md)

## Tech stack

| Layer | Technology |
|---|---|
| Backend | PHP 8.2+, Yii 2 (MVC, ActiveRecord, RBAC) |
| Database | MySQL, with versioned migrations |
| Background jobs | `yii2-queue` (ZIP generation) |
| Documents | `dompdf` (PDF export) |
| Front end | Yii views + Bootstrap |
| Quality | Codeception tests, PHPStan, PHP_CodeSniffer |
| Dev environment | Docker Compose or Vagrant |

## Architecture

```
frontend/      # advertiser area (campaign wizard, uploads, downloads)
backend/       # admin back office (review, companies, users, audit log)
common/
├── models/    # Campaign, CampaignAsset, Company, User, AuditLog, Notification…
├── services/  # CampaignService, AssetService, NotificationService, GamService…
├── components/# PdfService, ZipGeneratorJob, SecurityFilter
└── helpers/   # UTMBuilderHelper
migrations/    # database schema
docs/          # specs: asset rules, status machine, emails, integrations
```

Business logic lives in **services**, so the controllers stay thin and the same rules apply in both the client and the admin area.

## Getting started

```bash
git clone https://github.com/Teixeira1221/ad-management.git
cd ad-management
composer install

# configure the database (DB_DSN, DB_USERNAME, DB_PASSWORD) and SMTP in .env
php yii migrate

# run with Docker…
docker compose up -d        # http://localhost:8000
# …or with PHP's built-in server
php yii serve
```

## Documentation

- [Creative asset specifications](docs/asset-specs.md)
- [Campaign status machine](docs/status-transitions.md)
- [Email templates](docs/email-templates.md)
- [Google Ad Manager integration](docs/gam-integration.md)
- [Slack / Teams integration](docs/slack-teams-integration.md)

## License

BSD-3-Clause. Built on the [Yii 2 application template](https://github.com/yiisoft/yii2-app-basic).
