Here's the complete updated project plan for your Laravel car marketplace with the new registration requirements.

## Project Overview

A car marketplace platform built with Laravel where both companies and private individuals can list vehicles for sale. Users self-register by selecting their account type (buyer/seller) and seller type (individual/company) without admin approval. Admins can delete or deactivate accounts as needed.

## Core Pages Structure

### Public-Facing Pages
- **Homepage**: Hero section with search bar, featured vehicles, browse by category, top deals
- **Search/Listings Page**: Grid/list view with filters, sorting options
- **Vehicle Detail Page**: Image gallery, specifications, price, seller info, contact CTA
- **Advanced Search**: Comprehensive filters for brand, model, price, fuel type, location
- **Compare Vehicles**: Side-by-side comparison tool
- **Seller Profiles**: Public profiles for both individual and company sellers showing their inventory, ratings, contact info
- **About Us, Contact, Blog/Resources**

### Buyer Dashboard Pages
- **Dashboard**: Overview of saved vehicles, recent searches, notifications
- **Wishlist**: Bookmarked vehicles
- **Inquiries**: Messages sent to sellers
- **Notifications**: Alerts for new matching listings
- **Profile Settings**: Update personal information, password

### Seller Dashboard Pages (Individual & Company)
- **Dashboard**: Analytics showing total listings, views, inquiries, active listings
- **Add Vehicle**: Form to create new listings with image upload
- **My Listings**: Manage all vehicles (edit, delete, mark as sold)
- **Inquiries/Leads**: View and respond to buyer messages
- **Profile Management**: Update seller information (company sellers have additional fields: company name, address, logo, description)
- **Statistics**: Detailed metrics on listing performance

### Admin Panel Pages
- **Dashboard**: Platform overview with user count, listing count, activity metrics
- **User Management**: List all users with filters (account type, seller type, status), search functionality, deactivate or delete accounts
- **Vehicle Management**: View all listings, delete inappropriate content
- **Featured Listings**: Promote specific vehicles to homepage
- **Reports**: Platform analytics, user behavior

## Registration & Authentication Flow

### Registration Steps
1. **Account Type Selection**: Radio buttons for "Buyer" or "Seller"
2. **Seller Type Selection**: If seller selected, show additional radio buttons for "Individual" or "Company"
3. **Registration Form**: Dynamic fields based on selections
    - All users: name, email, password, phone
    - Company sellers: additional fields for company name, address, city, postal code
4. **Auto-activation**: Users are immediately active upon registration, no admin approval needed

### User Types
- **Buyers**: Can browse, save, and inquire about vehicles
- **Individual Sellers**: Can list vehicles with personal profile
- **Company Sellers**: Can list vehicles with company profile, logo, business details

## Database Schema

### Core Tables
- **users**: id, name, email, password, account_type (buyer/seller), seller_type (individual/company), phone, is_active, timestamps
- **company_profiles**: id, user_id, company_name, registration_number, vat_number, address, city, postal_code, website, description, logo, rating, total_reviews, timestamps
- **vehicles**: id, user_id, title, status, brand, model, year, mileage, fuel_type, transmission, color, doors, seats, price, location, description, is_featured, views, timestamps
- **vehicle_images**: id, vehicle_id, image_path, is_primary, image_order, timestamps
- **inquiries**: id, vehicle_id, buyer_id, seller_id, message, status, timestamps
- **wishlists**: id, user_id, vehicle_id, timestamps
- **reviews**: id, reviewer_id, seller_id, rating, comment, timestamps

## Laravel Implementation

### Middleware & Route Groups
- **Public routes**: Homepage, listings, vehicle details, search
- **Buyer routes**: Protected by `auth` and `account_type:buyer` middleware
- **Seller routes**: Protected by `auth` and `account_type:seller` middleware (accessible to both individual and company sellers)
- **Admin routes**: Protected by `auth` and `is_admin` middleware

### Key Features
- **Role-based access control**: Single users table with account_type and seller_type columns
- **Dynamic registration form**: JavaScript to show/hide fields based on user selection
- **Seller profile differentiation**: Individual sellers show personal info, company sellers show company_profiles relationship data
- **Admin moderation**: Deactivate accounts (set is_active = false) or permanently delete with cascade

### Laravel Packages
- **Laravel Breeze/Jetstream**: Authentication scaffolding
- **Spatie Media Library**: Image management for vehicles
- **Laravel Scout + Meilisearch**: Full-text search functionality
- **Intervention Image**: Image processing and thumbnails

## Essential Features

### Search & Filtering
- Full-text search across brand, model, title
- Multiple filters: price range, fuel type, transmission, year, mileage, location
- Saved searches with notifications
- Sort by: price, date posted, mileage, popularity

### Communication
- Inquiry forms on vehicle pages
- Internal messaging system between buyers and sellers
- Email notifications for new inquiries, messages

### Trust & Transparency
- Seller ratings and reviews
- View count on listings
- Verified company badge for company sellers
- Report listing functionality

### Admin Controls
- **User Management**: Search users, filter by type, view details, deactivate/delete
- **Content Moderation**: Delete inappropriate listings
- **Analytics Dashboard**: User growth, listing trends, platform activity

This structure gives you a complete Laravel-based car marketplace with flexible user registration, no approval bottlenecks, and full admin control for content moderation.
