<div align="center">
  <h1>Funky Club</h1>
  <h3>Full-Stack Sustainable Thrift & Peer-to-Peer Wardrobe Rental Platform</h3>
  <p>
    An end-to-end circular fashion marketplace unifying pre-loved apparel resale and date-bound occasion rentals, engineered with Core PHP, a 20-table 3NF MySQL architecture, AJAX, jQuery, and Bootstrap.
  </p>

  
</div>

---

## Executive Summary

Fast fashion contributes significantly to textile waste, while high-value occasion wear frequently goes unworn after a single event. **Funky Club** addresses both challenges within a single unified commerce ecosystem:

* **Curated Thrift Marketplace:** Enables verified sellers to list pre-loved clothing with multi-photo galleries and real-time stock control.
* **Date-Bound Clothing Rentals:** Allows customers to rent occasion outfits for custom date windows rather than purchasing single-use garments.
* **Governed Multi-Vendor Ecosystem:** Protects buyer trust through administrator-led seller verification (`seller_status` approval workflow), normalized taxonomy management, and structured dispute resolution.

---

## Engineering Highlights & Architectural Decisions

* **Strict 3NF Relational Database Design (`db_thrift`):** Decomposed the data layer into **20 normalized tables** to eliminate update/insertion anomalies and enforce referential integrity across users, dual product catalogs (`tbl_product` vs. `tbl_rentproducts`), multi-level locations, and bookings.
* **Asynchronous UI Without Page Reloads:** Built custom PHP/AJAX endpoints (`Assets/AjaxPages/`) for cascading geographic dropdowns (District -> Place), category-to-subcategory filtering, live shopping cart mutations, and star ratings.
* **Session-Based Role-Based Access Control (RBAC):** Segregated application routes into isolated modules (`Admin/`, `Seller/`, `User/`, `Guest/`) with server-side session validation preventing unauthorized privilege escalation.
* **Dual-Flow Order & Rental Lifecycle:** Engineered separate transaction pipelines for outright cart purchases (`tbl_cart` -> `tbl_booking`) and date-calculated rental reservations (`tbl_rentproductbooking`).

---

## Visual Walkthrough

<table>
  <tr>
    <td align="center" width="50%">
      <strong>Landing Page & Brand Entry</strong><br /><br />
      <img src="screenshots/Homepage.png" alt="Landing Page" width="100%" />
    </td>
    <td align="center" width="50%">
      <strong>Thrift Store & Multi-Attribute Filtering</strong><br /><br />
      <img src="screenshots/Thrift%20Store.png" alt="Thrift Catalog" width="100%" />
    </td>
  </tr>
  <tr>
    <td align="center" width="50%">
      <strong>Occasion & Wardrobe Rental Catalog</strong><br /><br />
      <img src="screenshots/Rent%20Product.png" alt="Rental Catalog" width="100%" />
    </td>
    <td align="center" width="50%">
      <strong>Date-Bound Rental Booking Flow</strong><br /><br />
      <img src="screenshots/Rent%20Booking.png" alt="Rental Booking" width="100%" />
    </td>
  </tr>
  <tr>
    <td align="center" width="50%">
      <strong>Seller Order Fulfillment Portal</strong><br /><br />
      <img src="screenshots/Order%20receive.png" alt="Seller Dashboard" width="100%" />
    </td>
    <td align="center" width="50%">
      <strong>Administrator Governance & Verification</strong><br /><br />
      <img src="screenshots/Admin.png" alt="Admin Dashboard" width="100%" />
    </td>
  </tr>
</table>

---

## Core Functional Modules

| Module | Directory | Key Capabilities |
| :--- | :--- | :--- |
| **Administrator** | `Admin/` | Seller KYC/proof verification (`SellerVerification.php`), master catalog attributes (`category.php`, `Subcategory.php`, `Size.php`, `Color.php`, `Material.php`), regional hierarchy (`district.php`, `place.php`), and complaint resolution (`ViewComplaint.php`, `Reply.php`). |
| **Seller** | `Seller/` | Dual product listing (`Addproduct.php`), multi-image gallery uploads (`AddGallery.php`), inventory adjustments (`Addstock.php`), order tracking (`ViewBookedProducts.php`), and customer dispute responses (`Viewcomplaint.php`). |
| **Customer** | `User/` | AJAX multi-criteria product search, persistent thrift cart (`MyCart.php`), thrift checkout (`Checkoutcart.php`), date-range rental booking (`Rentbooking.php`), order history, product reviews (`Rating.php`), and support tickets (`Complaint.php`). |
| **Guest** | `Guest/` | Public storefront preview, customer onboarding (`UserRegistration.php`), merchant onboarding with identity proof upload (`SellerRegistration.php`), and unified authentication (`Login.php`). |

---

## Database Schema Overview (3NF)

The MySQL schema (`database/db_thrift (3).sql`) organizes 20 tables across 6 functional domains:

```text
├── Identity & RBAC ─────────▶ tbl_admin, tbl_user, tbl_seller
├── Dual Product Catalog ────▶ tbl_product, tbl_rentproducts, tbl_gallery, tbl_stock
├── Normalized Attributes ───▶ tbl_category, tbl_subcategory, tbl_size, tbl_color, tbl_material, tbl_gender
├── Geographic Hierarchy ────▶ tbl_district, tbl_place
├── Commerce & Rentals ──────▶ tbl_cart, tbl_booking, tbl_rentproductbooking
└── Trust & Governance ──────▶ tbl_rating, tbl_complaint

```

---

## Repository Structure

```text
Funky-Club-Thrift-Rental-Platform/
├── Admin/                  # Admin governance, seller approval, and master taxonomy CRUD
├── Assets/
│   ├── AjaxPages/          # Asynchronous PHP endpoints for cart, filters, and ratings
│   ├── Connection/         # MySQLi database connection configuration (Connection.php)
│   ├── JQ/                 # jQuery dependencies
│   ├── Templates/          # Bootstrap 5 UI assets, stylesheets, and client scripts
│   └── files/              # Media storage for product galleries, avatars, and seller proofs
├── Guest/                  # Public authentication and role-based registration workflows
├── Seller/                 # Merchant inventory, gallery, stock, and order fulfillment portal
├── User/                   # Customer thrift/rental storefronts, cart, checkout, and bookings
├── database/
│   └── db_thrift (3).sql   # Complete 20-table 3NF MySQL schema with seeded demo data
├── documentation/          # System analysis, architecture docs, and project specification
├── screenshots/            # Application UI walkthrough captures
├── index.php               # Root application entry point
└── LICENSE                 # MIT License

```

---

## Local Development Setup

### Prerequisites

* **XAMPP / WAMP** with **PHP 7.4+** (or PHP 8.x), **Apache**, and **MySQL / MariaDB**

### Installation Steps

1. **Clone the repository** into your local web root (`htdocs` for XAMPP):
```bash
cd C:\xampp\htdocs
git clone https://github.com/archana-o-p/Funky-Club-Thrift-Rental-Platform.git

```


2. **Start Apache and MySQL** via the XAMPP Control Panel.
3. **Import the Database:**
* Open `http://localhost/phpmyadmin`
* Create a new database named **`db_thrift`**
* Select **`db_thrift`** -> **Import** -> select `database/db_thrift (3).sql` -> click **Import**


4. **Verify Connection Configuration** (`Assets/Connection/Connection.php`):
```php
$server   = "localhost";
$username = "root";
$password = "";
$DB       = "db_thrift";

```


5. **Run Locally:** Open `http://localhost/Funky-Club-Thrift-Rental-Platform/` in your browser.

---

## Demo Accounts

Pre-seeded credentials included in `db_thrift (3).sql` for immediate testing across all roles (`Guest/Login.php`):

| Role | Email | Password |
| --- | --- | --- |
| **Administrator** | `varun@gmail.com` | `Varun@12` |
| **Verified Seller** | `danush@gmail.com` | `Danush@22` |
| **Customer** | `akshay@gmail.com` | `Akshay@22` |

---

## Future Roadmap

* **Security Hardening:** Migrate legacy `mysqli` queries to PDO/MySQLi prepared statements and implement `password_hash()` (bcrypt/Argon2) credential hashing.
* **Payment Gateway Integration:** Integrate Razorpay / Stripe test-mode webhooks for automated payment verification on thrift and rental checkouts.
* **Automated Rental Availability Calendar:** Add real-time date-conflict locking on `tbl_rentproductbooking` to prevent overlapping reservations on the same garment.

---

## Author & License

**Archana O P**

GitHub: [@archana-o-p](https://github.com/archana-o-p)

Distributed under the **MIT License**. See [`LICENSE`](LICENSE) for more information.

```
