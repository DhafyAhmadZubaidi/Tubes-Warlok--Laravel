# Graph Report - Tubes-Warlok--Laravel  (2026-12-30)

## Corpus Check
- 84 files · ~63,473 words
- Verdict: corpus is large enough that graph structure adds value.
- Unclassified: 20 file(s) not represented in the graph (top: (none) 17, .example 1, .xml 1)

## Summary
- 565 nodes · 995 edges · 50 communities (17 shown, 33 thin omitted)
- Extraction: 97% EXTRACTED · 3% INFERRED · 0% AMBIGUOUS · INFERRED: 34 edges (avg confidence: 0.87)
- Token cost: 0 input · 0 output

## Graph Freshness
- Built from commit: `445bbb9a`
- Run `git rev-parse HEAD` and compare to check if the graph is stale.
- Run `graphify update .` after code changes (no API cost).

## Community Hubs (Navigation)
- Consumer Flow & Reservations
- Admin & Merchant Controllers
- Composer PHP Dependencies
- WarLok Motion Design System
- Database Migrations & Schema
- Eloquent Domain Models
- Frontend NPM Dependencies
- Project Documentation & Features
- Auth & Role Middleware
- MerchantController.php
- App Service Provider
- Store
- Indomie Cabe Ijo Asset
- Indomie Soto Asset
- Sunlight Dish Soap Asset
- MidtransPaymentService
- Unit Test Suite
- Bottled Water Asset
- White Rice Asset
- Map Pin Icon Asset
- Chicken Egg Asset
- Auth Login View
- Auth Register View
- Master App Layout
- Admin Dashboard View
- Admin Verification View
- Consumer Dashboard View
- Consumer Profile View
- Consumer Reservation View
- Consumer Showcase View
- Consumer Reviews View
- Merchant Dashboard View
- Merchant Inventory View
- Merchant Profile View
- Merchant Reservation View
- Merchant Reviews View
- Robots Crawler Policy
- admin/profil.blade.php

## God Nodes (most connected - your core abstractions)
1. `User` - 29 edges
2. `Store` - 28 edges
3. `Product` - 24 edges
4. `KonsumenController` - 20 edges
5. `Reservation` - 20 edges
6. `MerchantController` - 17 edges
7. `MidtransPaymentService` - 17 edges
8. `init()` - 17 edges
9. `SecurityAuditFixesTest` - 15 edges
10. `AddressGeocoderService` - 13 edges

## Surprising Connections (you probably didn't know these)
- `{closure#2}()` --references--> `ReservationExpirationService`  [EXTRACTED]
  routes/console.php → app/Services/ReservationExpirationService.php
- `{closure#4}()` --references--> `Product`  [EXTRACTED]
  app/Http/Controllers/KonsumenController.php → app/Models/Product.php
- `MidtransWebhookController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/MidtransWebhookController.php → app/Http/Controllers/Controller.php
- `{closure#4}()` --references--> `Reservation`  [EXTRACTED]
  app/Services/ReservationExpirationService.php → app/Models/Reservation.php
- `AdminController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AdminController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (50 total, 33 thin omitted)

### Community 0 - "Consumer Flow & Reservations"
Cohesion: 0.05
Nodes (16): {closure#10}(), {closure#11}(), {closure#12}(), {closure#13}(), {closure#15}(), {closure#7}(), {closure#8}(), {closure#9}() (+8 more)

### Community 1 - "Admin & Merchant Controllers"
Cohesion: 0.06
Nodes (8): AdminController, AuthController, Controller, GeocodeController, KonsumenController, MerchantController, AddressGeocoderService, SafeImageUpload

### Community 2 - "Composer PHP Dependencies"
Cohesion: 0.04
Nodes (48): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+40 more)

### Community 3 - "WarLok Motion Design System"
Cohesion: 0.09
Nodes (24): clearMagnet(), clearTilt(), enhanceDialogs(), enhanceDropdown(), enhanceFlashAlerts(), formatValue(), guessLoadingText(), handleMove() (+16 more)

### Community 4 - "Database Migrations & Schema"
Cohesion: 0.06
Nodes (26): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+18 more)

### Community 5 - "Eloquent Domain Models"
Cohesion: 0.10
Nodes (4): {closure#4}(), {closure#6}(), Product, User

### Community 6 - "Frontend NPM Dependencies"
Cohesion: 0.12
Nodes (19): devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7, private (+11 more)

### Community 7 - "Project Documentation & Features"
Cohesion: 0.13
Nodes (20): MySQL Database warlok_tubes, .env.example, Kelola Inventaris Kios, Reservasi Barang (Hold Stok), Review Ulasan Toko, Showcase & Radius Pencarian Barang, Ulasan Komunitas & Voting Stok, Verifikasi Pendaftaran Multi-Role (+12 more)

### Community 8 - "Auth & Role Middleware"
Cohesion: 0.21
Nodes (4): RoleMiddleware, SecurityHeadersMiddleware, {closure#1}(), {closure#2}()

### Community 11 - "Store"
Cohesion: 0.08
Nodes (8): {closure#3}(), {closure#1}(), Store, AllFeatureFlowsTest, ExampleTest, SecurityAuditFixesTest, TestCase, AlgorithmAuditTest

### Community 13 - "Indomie Cabe Ijo Asset"
Cohesion: 0.50
Nodes (5): Indomie Brand 40th Anniversary Packaging with Halal Logo, Isolated White-Background Menu Item Thumbnail Asset, Indomie Goreng Cabe Ijo Product Packshot, Indomie Mi Goreng Rasa Cabe Ijo (Green Chili Instant Noodles), Serving Suggestion: Green Chili Fried Noodles with Boiled Egg, Sliced Beef, and Chili Garnish

### Community 14 - "Indomie Soto Asset"
Cohesion: 0.40
Nodes (5): Indomie Soto Mie Product Image (indomie soto.jpeg), Indomie Brand (PT Indofood CBP Sukses Makmur), E-Commerce Product Thumbnail Asset (Instant Noodles Category), Indomie Mi Instan Rasa Soto Mie (70g Instant Noodle Soup), White-Background Green/Yellow Packet with Soto Bowl Serving Suggestion (Egg, Lime, Beef Cubes, Tomato, Scallions)

### Community 15 - "Sunlight Dish Soap Asset"
Cohesion: 0.50
Nodes (5): Isolated white-background product catalog thumbnail for household cleaning item, Halal certification badge alongside green lime slice, sparkling plate, and wine glass visuals, Product photo of Sunlight Jeruk Nipis 100 dishwashing soap sachet (sabun.jpeg), Rp 2000 hanging refill sachet pouch with Ekstra Isi 20% promo banner and fast-rinse formulation badge, Sunlight Jeruk Nipis 100 Liquid Dishwashing Soap (Cairan Pencuci Piring)

### Community 18 - "Bottled Water Asset"
Cohesion: 0.50
Nodes (4): air kemasan.jpeg - Bottled Water Product Image, Packaged Drinking Water Storefront Catalog Asset (Air Kemasan), Clear Unbranded Ribbed PET Water Bottle with Blue Screw Cap, Isolated Centered Studio Product Cutout on White Background

### Community 19 - "White Rice Asset"
Cohesion: 0.67
Nodes (4): Baked Checkerboard Transparency Background and Pngtree Watermark, beras.jpeg (Uncooked White Rice Product Image), Staple Grocery Catalog Product Asset (Sembako), Uncooked White Rice Grains Mound (Beras)

### Community 20 - "Map Pin Icon Asset"
Cohesion: 0.67
Nodes (4): lokasi.jpeg (Red Map Pin Icon Asset), Baked Gray-and-White Transparency Checkerboard Background (Opaque JPEG Artifact), Flat Red Teardrop Map Location Pin Icon with Hollow Circular Center, Location and Address Indicator UI Icon

### Community 21 - "Chicken Egg Asset"
Cohesion: 0.67
Nodes (4): telur.jpeg product image asset: single smooth brown chicken egg on a checkerboard background, Single brown chicken egg (telur) rendered with smooth gradient shading and an upper-center highlight, Product catalog thumbnail asset representing eggs as a staple grocery item in Warlok, Baked-in gray-and-white checkerboard background simulating transparency in a non-alpha JPEG file

## Knowledge Gaps
- **43 isolated node(s):** `layouts.app`, `partials.theme-head`, `partials.ui-widgets`, `partials.theme-head`, `partials.ui-widgets` (+38 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 213 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **33 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Eloquent Domain Models` to `Consumer Flow & Reservations`, `Admin & Merchant Controllers`, `MerchantController.php`, `Store`?**
  _High betweenness centrality (0.050) - this node is a cross-community bridge._
- **What connects `layouts.app`, `partials.theme-head`, `partials.ui-widgets` to the rest of the system?**
  _43 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Consumer Flow & Reservations` be split into smaller, more focused modules?**
  _Cohesion score 0.051715309779825906 - nodes in this community are weakly interconnected._
- **Why does `Store` connect `Store` to `Consumer Flow & Reservations`, `Admin & Merchant Controllers`, `Eloquent Domain Models`, `MerchantController.php`?**
  _High betweenness centrality (0.045) - this node is a cross-community bridge._
- **Should `Admin & Merchant Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.05938037865748709 - nodes in this community are weakly interconnected._
- **Why does `Product` connect `Eloquent Domain Models` to `Consumer Flow & Reservations`, `Admin & Merchant Controllers`, `MerchantController.php`, `Store`, `MidtransPaymentService`?**
  _High betweenness centrality (0.029) - this node is a cross-community bridge._
- **Should `Composer PHP Dependencies` be split into smaller, more focused modules?**
  _Cohesion score 0.04081632653061224 - nodes in this community are weakly interconnected._