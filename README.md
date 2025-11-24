# 🛡️ Hydra License Manager

A powerful, self-hosted software license management system built with Laravel. Perfect for developers selling software on CodeCanyon, Gumroad, or independently.

![License](https://img.shields.io/badge/license-MIT-blue.svg)
![Laravel](https://img.shields.io/badge/Laravel-12.x-red.svg)
![PHP](https://img.shields.io/badge/PHP-8.2+-purple.svg)

## ✨ Features

### License Management
- 🔑 Generate unique license keys (format: `XXXX-XXXX-XXXX-XXXX`)
- 📊 Track license status (active, expired, suspended, revoked)
- 🔄 Multiple license types (Standard, Extended, Lifetime)
- ⏰ Expiration date support
- 🔢 Configurable activation limits per license

### Activation System
- 🌐 Domain-based activation tracking
- 💻 Machine ID support for desktop apps
- 📍 IP address logging
- 🔓 Easy deactivation for license transfers

### Customer Management
- 👥 Customer database with license history
- 🚫 Block/unblock customers
- 📧 Email-based customer lookup

### Product Management
- 📦 Multiple products support
- 🏷️ Version tracking
- 💰 Price management

### REST API
- ✅ License verification endpoint
- 🔐 Activation/deactivation API
- 🔍 Quick license check
- 📄 JSON responses

## 🚀 Quick Start

### Requirements
- PHP 8.2+
- MySQL 5.7+ or SQLite
- Composer

### Installation

```bash
# Clone the repository
git clone https://github.com/hexa-bin/hydra-license-manager.git
cd hydra-license-manager

# Install dependencies
composer install

# Copy environment file
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Create admin user
php artisan make:user

# Start development server
php artisan serve
```

### Production Deployment

```bash
# Optimize for production
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
chmod -R 755 storage bootstrap/cache
```

## 📡 API Documentation

### Verify License
```http
POST /api/license/verify
Content-Type: application/json

{
    "license_key": "ABCD-EFGH-IJKL-MNOP",
    "product_slug": "my-product"
}
```

**Response:**
```json
{
    "success": true,
    "license": {
        "type": "standard",
        "status": "active",
        "max_activations": 3,
        "activations_used": 1,
        "activations_remaining": 2,
        "expires_at": "2025-12-31T23:59:59+00:00",
        "product": {
            "name": "My Product",
            "version": "1.0.0"
        }
    }
}
```

### Activate License
```http
POST /api/license/activate
Content-Type: application/json

{
    "license_key": "ABCD-EFGH-IJKL-MNOP",
    "product_slug": "my-product",
    "domain": "example.com"
}
```

### Deactivate License
```http
POST /api/license/deactivate
Content-Type: application/json

{
    "license_key": "ABCD-EFGH-IJKL-MNOP",
    "domain": "example.com"
}
```

### Quick Check
```http
GET /api/license/check?license_key=ABCD-EFGH-IJKL-MNOP
```

## 🔧 Integration Examples

### PHP Integration
```php
function verifyLicense($licenseKey, $productSlug) {
    $response = Http::post('https://your-domain.com/api/license/verify', [
        'license_key' => $licenseKey,
        'product_slug' => $productSlug,
    ]);
    
    return $response->json();
}
```

### WordPress Integration
```php
function check_license() {
    $license_key = get_option('my_plugin_license');
    
    $response = wp_remote_post('https://your-domain.com/api/license/verify', [
        'body' => [
            'license_key' => $license_key,
            'product_slug' => 'my-wordpress-plugin',
        ]
    ]);
    
    $data = json_decode(wp_remote_retrieve_body($response), true);
    
    return $data['success'] ?? false;
}
```

## 📁 Project Structure

```
hydra-license-manager/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin panel controllers
│   │   └── Api/             # API controllers
│   └── Models/
│       ├── License.php      # License model
│       ├── Product.php      # Product model
│       ├── Customer.php     # Customer model
│       └── Activation.php   # Activation model
├── database/
│   └── migrations/          # Database migrations
├── resources/views/
│   ├── admin/               # Admin panel views
│   └── layouts/             # Layout templates
└── routes/
    ├── web.php              # Web routes
    └── api.php              # API routes
```

## 🛒 Use Cases

- **CodeCanyon Products**: Manage licenses for your Envato marketplace items
- **WordPress Plugins/Themes**: License verification for premium products
- **Desktop Applications**: Machine-based activation
- **SaaS Products**: Subscription license management
- **Mobile Apps**: API-based license verification

## 📄 License

MIT License - feel free to use for commercial projects.

## 🤝 Support

- GitHub Issues: [Report bugs](https://github.com/hexa-bin/hydra-license-manager/issues)
- Email: support@compilelog.com

---

Made with ❤️ by [CompiLog](https://compilelog.com)
