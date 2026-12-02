# Catalog

Catalog lists a product, a price, a unit, and whether it is for sale.

![List of Product Catalog records in Catalog](docs/screenshots/list.svg)

![New Catalog form in Catalog](docs/screenshots/form.svg)

![Pocket view of Catalog](docs/screenshots/pocket.svg)

Catalog is the Product Catalog for a person in Edinburgh. The only working list in the admin is **Catalog**. Records live in `catalog_products`. The public page says what the product is. The admin is where the records are typed.

## What this product is for

Someone reaches for Catalog when they need product written down before the day moves on. Catalog lists a product, a price, a unit, and whether it is for sale. The city on the home page is Edinburgh because that is the place this build is voiced for. It is not a survey laboratory, not a twelve-department government portal, and not a renamed copy of the app next to it.

You sign in, open Catalog, and add a row. Each row is one product catalog entry. There is no second product hiding in the menu.

## Pictures of the product

The three pictures at the top are the Catalog screens, not a shared mock. The list shows saved rows. The form shows a new catalog entry. The pocket view is the same record on a phone. The words on each picture are this app's own fields: Product, Price, Unit, For sale.

## Every field, explained

| Label | Column | Type | Choices |
| --- | --- | --- | --- |
| Product | `name` | string | free value |
| Price | `price` | decimal | free value |
| Unit | `unit` | string | free value |
| For sale | `for_sale` | bool | free value |

- **Product** (`name`) is the string a person fills when they are working in Catalog. On the Catalog screen it is not optional decoration. Example: Product 1.
- **Price** (`price`) is the decimal a person fills when they are working in Catalog. On the Catalog screen it is not optional decoration. Example: 18.50.
- **Unit** (`unit`) is the string a person fills when they are working in Catalog. On the Catalog screen it is not optional decoration. Example: Unit 1.
- **For sale** (`for_sale`) is the bool a person fills when they are working in Catalog. On the Catalog screen it is not optional decoration. Example: yes.

## Three saved records

| Product | Price | Unit | For sale |
| --- | --- | --- | --- |
| Product 1 | 18.50 | Unit 1 | yes |
| Product 2 | 36.50 | Unit 2 | no |
| Product 3 | 54.50 | Unit 3 | yes |

Read the first row as a real entry a person in Edinburgh would save on a Tuesday. The second row is the follow-up. The third row is the one they almost forgot. None of these rows are shared with another app in this set.

## Install

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

The database is MySQL in `.env`. SQLite is fine for a first look if you point `DB_CONNECTION` at sqlite. Queues use the database driver already in the template. Sign-in for the seeded admin is `admin@example.com` / `password`. Change that password before anyone else can open the machine.

## What you do after sign-in

1. Open `/admin` and sign in.
2. The dashboard counts how many catalog rows exist.
3. Open **Catalog**.
4. Create a row. Start with **Product**.
5. Fill Price, Unit, For sale.
6. Save. The list shows the new row. Edit it when the fact changes. Delete it when it is finished and you do not need the history.

Search works on the text columns. Dates sort. Toggles show as icons.

## Left out on purpose

Catalog does not invoice customers, hire staff, or run a laboratory menu. Those screens from the shared starter are not in the admin. If a task needs a different record, it belongs in a different app. This one stays on product catalog.

## What ships next

- Export the `catalog_products` table when a person asks for their own copy.
- Remind Edinburgh users the day before a dated **Price** falls due.
- Let two people share one Catalog login without overwriting each other's last edit.
- Add a quiet weekly email that lists open catalog rows and nothing else.

## Contact & portfolio

**Imran Ahmed** — Senior Full-Stack & AI Engineer

- Portfolio: https://imrandev.bd/
- Email: me@imrandev.bd
- GitHub: https://github.com/imranbru99
- X: https://x.com/imranbru99

