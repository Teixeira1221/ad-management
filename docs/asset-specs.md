# Creative Asset Specifications

This document defines the size limits, dimensions, allowed MIME types, and compliance rules for all advertising creative uploads supported by the Ad Portal.

## 1. Campaigns & Dimensions Requirements

The portal enforces strict dimensions matching during the image upload step:

| Code | Type Name | Required Width | Required Height | Max File Size | Allowed Formats / MIME Types |
|:---|:---|:---|:---|:---|:---|
| **MR** | Medium Rectangle | 300 px | 250 px | 2 MB (2048 KB) | `image/png`, `image/jpeg`, `image/gif`, `image/webp` |
| **LB** | Leaderboard | 728 px | 90 px | 2 MB (2048 KB) | `image/png`, `image/jpeg`, `image/gif`, `image/webp` |
| **NL** | Newsletter | 600 px | 74 px | 1 MB (1024 KB) | `image/png`, `image/jpeg`, `image/gif` |
| **HL** | Half Page | 300 px | 600 px | 3 MB (3072 KB) | `image/png`, `image/jpeg`, `image/gif`, `image/webp` |

---

## 2. Server-side Validation Workflow

Before a creative is stored:

1. **Size check**: Compares upload size against `max_file_size_kb` in the `asset_type_config` database table.
2. **MIME type verification**: Bypasses user-supplied extensions and checks binary contents using `finfo` (file information).
3. **Dimensions validation**: Uses PHP's `getimagesize()` to strictly match target width and height properties.
4. **Security normalization**: Strips EXIF headers to remove user/device metadata (GPS, Camera, and software versions) before saving.
5. **Sanitization**: Standardizes files on a safe naming structure (`asset_[random_hash].[ext]`) with sanitized alphanumeric extensions.
