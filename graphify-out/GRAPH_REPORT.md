# Graph Report - Tubes-Warlok--Laravel  (2026-12-27)

## Corpus Check
- Corpus is ~45,543 words - fits in a single context window. You may not need a graph.

## Summary
- 438 nodes · 669 edges · 48 communities (15 shown, 33 thin omitted)
- Extraction: 98% EXTRACTED · 2% INFERRED · 0% AMBIGUOUS · INFERRED: 15 edges (avg confidence: 0.89)
- Token cost: 0 input · 0 output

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
- App Service Provider
- Feature Test Suite
- Indomie Cabe Ijo Asset
- Indomie Soto Asset
- Sunlight Dish Soap Asset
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

## God Nodes (most connected - your core abstractions)
1. `User` - 23 edges
2. `KonsumenController` - 18 edges
3. `MerchantController` - 18 edges
4. `Store` - 17 edges
5. `init()` - 17 edges
6. `Product` - 15 edges
7. `Reservation` - 13 edges
8. `CartItem` - 11 edges
9. `AuthController` - 10 edges
10. `Review` - 10 edges

## Surprising Connections (you probably didn't know these)
- `{closure#4}()` --references--> `Product`  [EXTRACTED]
  app/Http/Controllers/KonsumenController.php → app/Models/Product.php
- `{closure#7}()` --references--> `CartItem`  [EXTRACTED]
  app/Http/Controllers/KonsumenController.php → app/Models/CartItem.php
- `{closure#8}()` --references--> `CartItem`  [EXTRACTED]
  app/Http/Controllers/KonsumenController.php → app/Models/CartItem.php
- `{closure#10}()` --references--> `CartItem`  [EXTRACTED]
  app/Http/Controllers/KonsumenController.php → app/Models/CartItem.php
- `AdminController` --inherits--> `Controller`  [EXTRACTED]
  app/Http/Controllers/AdminController.php → app/Http/Controllers/Controller.php

## Import Cycles
- None detected.

## Communities (48 total, 33 thin omitted)

### Community 0 - "Consumer Flow & Reservations"
Cohesion: 0.06
Nodes (12): {closure#10}(), {closure#3}(), {closure#4}(), {closure#6}(), {closure#7}(), {closure#8}(), CartItem, Product (+4 more)

### Community 1 - "Admin & Merchant Controllers"
Cohesion: 0.10
Nodes (5): AdminController, AuthController, Controller, KonsumenController, MerchantController

### Community 2 - "Composer PHP Dependencies"
Cohesion: 0.04
Nodes (47): pestphp/pest-plugin, php-http/discovery, autoload, autoload-dev, psr-4, psr-4, config, allow-plugins (+39 more)

### Community 3 - "WarLok Motion Design System"
Cohesion: 0.09
Nodes (24): clearMagnet(), clearTilt(), enhanceDialogs(), enhanceDropdown(), enhanceFlashAlerts(), formatValue(), guessLoadingText(), handleMove() (+16 more)

### Community 4 - "Database Migrations & Schema"
Cohesion: 0.09
Nodes (17): {closure#1}(), {closure#2}(), {closure#3}(), {closure#1}(), {closure#2}(), {closure#1}(), {closure#2}(), {closure#3}() (+9 more)

### Community 6 - "Frontend NPM Dependencies"
Cohesion: 0.12
Nodes (19): devDependencies, axios@^1.11.0, concurrently@^9.0.1, laravel-vite-plugin@^2.0.0, tailwindcss@^4.0.0, @tailwindcss/vite@^4.0.0, vite@^7.0.7, private (+11 more)

### Community 7 - "Project Documentation & Features"
Cohesion: 0.13
Nodes (20): MySQL Database warlok_tubes, .env.example, Kelola Inventaris Kios, Reservasi Barang (Hold Stok), Review Ulasan Toko, Showcase & Radius Pencarian Barang, Ulasan Komunitas & Voting Stok, Verifikasi Pendaftaran Multi-Role (+12 more)

### Community 8 - "Auth & Role Middleware"
Cohesion: 0.21
Nodes (3): RoleMiddleware, {closure#1}(), {closure#2}()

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
- **42 isolated node(s):** `layouts.app`, `layouts.app`, `partials.theme-head`, `partials.ui-widgets`, `partials.theme-head` (+37 more)
  These have ≤1 connection - possible missing edges or undocumented components. (Counts symbols only; 182 node(s) total have ≤1 connection when file, concept and rationale nodes are included.)
- **33 thin communities (<3 nodes) omitted from report** — run `graphify query` to explore isolated nodes.

## Suggested Questions
_Questions this graph is uniquely positioned to answer:_

- **Why does `User` connect `Eloquent Domain Models` to `Consumer Flow & Reservations`, `Admin & Merchant Controllers`?**
  _High betweenness centrality (0.038) - this node is a cross-community bridge._
- **What connects `layouts.app`, `layouts.app`, `partials.theme-head` to the rest of the system?**
  _42 weakly-connected nodes found - possible documentation gaps or missing edges._
- **Should `Consumer Flow & Reservations` be split into smaller, more focused modules?**
  _Cohesion score 0.06203007518796992 - nodes in this community are weakly interconnected._
- **Why does `Store` connect `Consumer Flow & Reservations` to `Admin & Merchant Controllers`, `Eloquent Domain Models`?**
  _High betweenness centrality (0.022) - this node is a cross-community bridge._
- **Should `Admin & Merchant Controllers` be split into smaller, more focused modules?**
  _Cohesion score 0.10256410256410256 - nodes in this community are weakly interconnected._
- **Why does `KonsumenController` connect `Admin & Merchant Controllers` to `Consumer Flow & Reservations`, `Web Route Definitions`?**
  _High betweenness centrality (0.018) - this node is a cross-community bridge._
- **Should `Composer PHP Dependencies` be split into smaller, more focused modules?**
  _Cohesion score 0.041666666666666664 - nodes in this community are weakly interconnected._