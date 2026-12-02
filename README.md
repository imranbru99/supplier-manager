# Supplierdesk

Supplierdesk keeps a supplier, what they sell you, and the lead time in days.

![List of Supplier Manager records in Supplierdesk](docs/screenshots/list.svg)

![New Suppliers form in Supplierdesk](docs/screenshots/form.svg)

![Pocket view of Supplierdesk](docs/screenshots/pocket.svg)

Supplierdesk is the Supplier Manager for a person in Kampala. The only working list in the admin is **Suppliers**. Records live in `suppliers`. The public page says what the product is. The admin is where the records are typed.

## The job

Someone reaches for Supplierdesk when they need supplier written down before the day moves on. Supplierdesk keeps a supplier, what they sell you, and the lead time in days. The city on the home page is Kampala because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Suppliers, and add a row. Each row is one supplier manager entry. There is no second product hiding in the menu.

## How it looks

The three pictures at the top are the Supplierdesk screens, not a shared mock. The list shows saved rows. The form shows a new suppliers entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Supplier, Sells you, Lead days, Active.

## The form

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Supplier | `name` | string | free value |
| Sells you | `sells` | string | free value |
| Lead days | `lead_days` | int | free value |
| Active | `active` | bool | free value |

- **Supplier** (`name`) is the string a person fills when they are working in Supplierdesk. On the Suppliers screen it is not optional decoration. Example: Supplier 1.
- **Sells you** (`sells`) is the string a person fills when they are working in Supplierdesk. On the Suppliers screen it is not optional decoration. Example: Sells you 1.
- **Lead days** (`lead_days`) is the int a person fills when they are working in Supplierdesk. On the Suppliers screen it is not optional decoration. Example: 3.
- **Active** (`active`) is the bool a person fills when they are working in Supplierdesk. On the Suppliers screen it is not optional decoration. Example: yes.

## A worked week

| Supplier | Sells you | Lead days | Active |
| --- | --- | --- | --- |
| Supplier 1 | Sells you 1 | 3 | yes |
| Supplier 2 | Sells you 2 | 7 | no |
| Supplier 3 | Sells you 3 | 11 | yes |

Read the first row as a real entry a person in Kampala would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Bring it up locally

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## The admin hour

1. Open `/admin` and sign in.
2. The dashboard counts how many suppliers rows exist.
3. Open **Suppliers**.
4. Create a row. Start with **Supplier**.
5. Fill Sells you, Lead days, Active.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## What you will not find

Supplierdesk does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on supplier manager.

## Road ahead

- Export the `suppliers` table when a person asks for their own copy.
- Remind Kampala users the day before a dated **Sells you** falls due.
- Let two people share one Supplierdesk login without overwriting each other's last edit.
- Add a quiet weekly email that lists open suppliers rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

