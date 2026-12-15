# Assignment Report Draft (Max 4 A4 Pages)

## A. Group Identity
- **Member 1:** [FULL NAME — STUDENT ID]
- **Member 2:** [FULL NAME — STUDENT ID]
- **Class:** [ENTER CLASS]

## B. Application Description
- **Application Name:** ATELIER VÉRON
- **Theme & Objectives:** Luxury Fashion & Editorial Streetwear E-Commerce Store. Built to provide a structured, database-backed catalog, shopping bag, checkout workflow, and administrative order/inventory management system.
- **Problem Addressed:** Eliminates manual spreadsheet tracking, prevents overselling via server-side stock validation and row locking, and preserves historical purchase prices in `order_items`.

## C. Application Features
- **Authentication & Authorization:** Registration, Login, Logout, password hashing, `auth` middleware on checkout/orders, and `admin` middleware on `/admin/*`.
- **CRUD Operations:**
  - `categories`: Full Create, Read, Update, Delete (with deletion guard if products exist).
  - `products`: Full Create, Read, Update, Delete (with image upload & deletion guard if ordered).
  - `orders`: Create at checkout, Read by owner/admin, Update status & payment status by admin (with idempotent stock restoration on cancellation).
  - `order_items`: Created atomically at checkout and displayed in order confirmation/detail views.

## D. Database
- **Tables:** `users`, `categories`, `products`, `orders`, `order_items`.
- **Relationships:** `User hasMany Order`; `Category hasMany Product`; `Order hasMany OrderItem`; `Product hasMany OrderItem`.

## E. Division of Responsibilities
| Member | Responsibilities |
| :--- | :--- |
| [Member 1 Name] | [Confirm actual contributions, e.g., migrations, models, auth, admin CRUD] |
| [Member 2 Name] | [Confirm actual contributions, e.g., storefront Blade views, cart, checkout, testing] |

## F. Application Screenshots Checklist
Capture genuine screenshots from the running app before submission:
- [ ] Login page (`/login`)
- [ ] Admin Dashboard (`/admin/dashboard`)
- [ ] Storefront Home & Product Catalog (`/`, `/catalog`)
- [ ] Admin Product Management CRUD (`/admin/products`)
- [ ] Admin Category Management CRUD (`/admin/categories`)
- [ ] Shopping Bag & Checkout (`/cart`, `/checkout`)
- [ ] Admin Order Management (`/admin/orders`)

## G. GitHub Repository Link
- [ENTER VERIFIED GITHUB REPOSITORY URL]

## H. Challenges and Solutions
- [Record actual challenges encountered by the group during setup, database configuration, or testing, and how they were resolved.]
