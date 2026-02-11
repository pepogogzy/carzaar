# Carzaar - Automotive Marketplace Platform

A comprehensive Laravel-based automotive marketplace that connects vehicle buyers and sellers. Carzaar provides a robust platform for individuals and dealerships to list vehicles, while offering buyers advanced search capabilities and direct communication with sellers.

## Live Demo

Visit the live application at: [https://carzaar.onrender.com](https://carzaar.onrender.com)

*Note: This deployment uses free hosting, so initial boot times may be slow and performance may vary during peak usage.*

**Docker Container**: Available at [Docker Hub](https://hub.docker.com/repository/docker/gogzy/carzaar-laravel-deploy/general)

The application is containerized using nginx-php-fpm with automated composer optimizations and is hosted on Render with managed PostgreSQL, auto-deployment from GitHub, SSL certificates, and CDN for static assets.

## Platform Screenshots

### Homepage
![Homepage](images/home.png)

### Vehicle Browse & Search
![Browse Vehicles](images/browse.png)

### Vehicle Details
![Vehicle Show Page](images/vehichle_show.png)

### Seller Dashboard
![Seller Dashboard](images/seller_dashboard.png)

### Messaging System
![Messages](images/messages.png)

### Vehicle Management
![Vehicle Edit](images/edit1.png)
![Advanced Vehicle Edit](images/edit2.png)

## Features

### Core Platform
- **Advanced Vehicle Search**: Filter by brand, model, price range, year, mileage, fuel type, location, and more
- **User Role System**: Separate interfaces for buyers, sellers (individual/company), and administrators
- **Responsive Design**: Modern, mobile-friendly interface built with Tailwind CSS
- **Real-time Communication**: Integrated messaging system between buyers and sellers
- **Review System**: Seller reputation management through buyer ratings and reviews

### For Buyers
- **Vehicle Discovery**: Browse comprehensive vehicle listings with detailed specifications
- **Wishlist Management**: Save favorite vehicles for later viewing
- **Direct Messaging**: Communicate directly with sellers about specific vehicles
- **Search Filters**: Real-time search with dynamic count updates
- **Seller Reviews**: Make informed decisions based on seller ratings and feedback

### For Sellers
- **Vehicle Management**: Create, edit, and manage vehicle listings with comprehensive details
- **Multi-image Support**: Upload and manage multiple vehicle photos with primary image selection
- **Company Profiles**: Dealership sellers can create detailed business profiles
- **Featured Listings**: Apply for premium placement on the homepage
- **Inquiry Management**: Handle and respond to buyer messages efficiently
- **Performance Analytics**: Track vehicle view statistics

### For Administrators
- **Dashboard Overview**: Comprehensive platform statistics and recent activity
- **User Management**: Oversee all platform users and accounts
- **Content Moderation**: Monitor vehicle listings and featured requests
- **Featured Request Approval**: Review and approve premium listing applications
- **Contact Management**: Handle platform-wide inquiries and support requests

## Technical Architecture

### Backend
- **Framework**: Laravel 12
- **Database**: PostgreSQL with comprehensive migrations
- **Authentication**: Laravel Breeze
- **Real-time**: Laravel Reverb for WebSocket functionality
- **File Storage**: Configurable (local/S3) for vehicle images

### Frontend
- **Styling**: Tailwind CSS with custom dark theme
- **Interactivity**: Alpine.js for dynamic user interactions
- **Asset Building**: Vite for optimized asset compilation
- **Responsive Design**: Mobile-first approach with cross-browser compatibility

### Database Design
The application features a well-structured database with models for:
- Users with role-based access control
- Vehicles with comprehensive specifications
- Vehicle images with primary and ordering support
- Brands and manufacturer management
- Messaging system with threaded conversations
- Reviews and rating calculations
- Featured request workflow
- Wishlist management
- Company profiles for dealerships

## Key Features in Detail

### Vehicle Specifications
Each vehicle listing includes:
- Basic Information: Make, model, year, price, mileage
- Technical Details: Fuel type, transmission, color, doors, seats
- Performance: Horsepower, engine specifications
- Location: Geographic location for local searches
- Media: Multiple high-quality images with primary image selection

### Communication System
- **Threaded Messaging**: Organized conversations between buyers and sellers
- **Read/Unread Status**: Track message status for better communication
- **Real-time Updates**: Instant notifications for new messages
- **Message Management**: Reply, delete, and organize conversations

### Featured Listings
- **Premium Placement**: Promoted vehicles on the homepage carousel
- **Approval Workflow**: Admin-controlled featured request system
- **Enhanced Visibility**: Increased exposure for premium listings
- **Performance Tracking**: Monitor featured listing effectiveness

### Search and Discovery
- **Dynamic Filtering**: Real-time search results with live count updates
- **Multiple Criteria**: Search by various vehicle attributes simultaneously
- **Brand Management**: Comprehensive vehicle manufacturer database
- **Location-based Search**: Find vehicles in specific geographic areas

## Installation & Deployment

### Quick Start with Docker
The application is containerized for easy deployment:

```bash
docker pull gogzy/carzaar-laravel-deploy:latest
docker run -p 80:80 -e DB_CONNECTION=pgsql -e DB_HOST=your-db-host -e DB_DATABASE=carzaar -e DB_USERNAME=your-username -e DB_PASSWORD=your-password carzaar-laravel-deploy:latest
```

### Manual Installation

#### Prerequisites
- PHP 8.2+
- Composer
- Node.js and npm
- PostgreSQL database

#### Setup Steps
1. Clone the repository
2. Install dependencies: `composer install` and `npm install`
3. Configure environment variables
4. Run database migrations: `php artisan migrate`
5. Seed the database: `php artisan db:seed`
6. Build assets: `npm run build`
7. Start the development server: `php artisan serve`
