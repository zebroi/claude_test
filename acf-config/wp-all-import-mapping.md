# WP All Import Pro 5 — Field Mapping Reference

## Preparation

1. Open the Excel file in LibreOffice Calc or Excel.
2. **File → Save As → CSV UTF-8 (with BOM)** — the BOM ensures correct Cyrillic encoding.
3. In WP All Import: **New Import → Upload CSV → Post Type: equestrian_location**.

---

## Unique Record Identifier

| Setting | Value |
|---|---|
| Unique key field | Column `ID` (Yandex Maps org ID) |
| Purpose | Prevents duplicate posts on re-import; use for incremental updates |

In WP All Import step 3, set **"Unique Identifier"** to `{ID[1]}`.

---

## Post Fields

| WP Field | XPath / Value | Notes |
|---|---|---|
| Post Title | `{Название[1]}` | |
| Post Status | `publish` | hardcoded |
| Post Slug | *(auto from title)* | WP generates; override only if needed |

---

## Taxonomy Mapping

| Taxonomy | XPath | Separator | Auto-create terms |
|---|---|---|---|
| `el_region` | `{Регион[1]}` | — | ✅ Yes |
| `el_city` | `{Город[1]}` | — | ✅ Yes (blank rows are skipped automatically) |
| `el_category` | `{Рубрика[1]}` | `, ` (comma-space) | ✅ Yes |
| `el_subcategory` | `{Подрубрика[1]}` | `, ` (comma-space) | ✅ Yes |

For `el_category` and `el_subcategory`, in WP All Import's taxonomy section:
- Enable **"Create new terms if they don't exist"**.
- Set **"Multiple Values Separator"** to `, ` (comma followed by space).

---

## ACF Field Mapping

### Group 1 — Identity & Geography

| ACF Name | XPath |
|---|---|
| `yandex_id` | `{ID[1]}` |
| `address` | `{Адрес[1]}` |
| `postal_code` | `{Индекс[1]}` |
| `latitude` | `{Широта[1]}` |
| `longitude` | `{Долгота[1]}` |

### Group 2 — Contacts

| ACF Name | XPath | Note |
|---|---|---|
| `phone_main` | `{Телефон[1]}` | |
| `phone_mobile` | `{Мобильный телефон[1]}` | |
| `email` | `{Email[1]}` | Stored as-is; may contain multiple addresses |
| `website` | `[xpath]substring-before(concat({Сайт[1]},', '),', ')` | Extracts first URL only |
| `working_hours` | `{Время работы[1]}` | |
| `payment_methods` | `{Способы оплаты[1]}` | |

**XPath for first URL only (website, telegram, youtube):**
```
substring-before(concat({Сайт[1]},', '),', ')
```
This works when the field contains either a single URL or multiple comma-separated URLs.

### Group 3 — Social Media

| ACF Name | XPath |
|---|---|
| `social_whatsapp` | `{whatsapp[1]}` |
| `social_viber` | `{viber[1]}` |
| `social_telegram` | `[xpath]substring-before(concat({telegram[1]},', '),', ')` |
| `social_vk` | `{vkontakte[1]}` |
| `social_ok` | `{odnoklassniki[1]}` |
| `social_youtube` | `[xpath]substring-before(concat({youtube[1]},', '),', ')` |

### Group 4 — Yandex Ratings

| ACF Name | XPath |
|---|---|
| `rating_score` | `{Рейтинг[1]}` |
| `rating_count` | `{Кол-во оценок[1]}` |
| `review_count` | `{Кол-во отзывов[1]}` |

### Groups 5 (Media — photos, reviews)

Leave empty on initial import. These will be populated by the Phase 2 Yandex scraper.

---

## Import Settings

| Setting | Value |
|---|---|
| Encoding | UTF-8 |
| Delimiter | `,` |
| Handle duplicates | **Update existing posts** (matched by Unique ID) |
| Images | Skip (Phase 2) |
| Run PHP after import | No |

---

## Post-Import Checklist

- [ ] Verify term counts for `el_region` (expect ~58) and `el_city` (expect ~127)
- [ ] Spot-check 3–5 records: open post, confirm lat/lng, yandex_id, phone
- [ ] Open a single location page — confirm map renders with pin
- [ ] Open region archive — confirm cluster map renders with all regional pins
- [ ] Go to **Settings → Permalinks → Save Changes** to flush rewrite rules
