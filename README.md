# 🎥 Laravel Video Streaming with Bunny.net

[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)
[![Laravel](https://img.shields.io/badge/Laravel-11.x-red.svg)](https://laravel.com)
[![PHP](https://img.shields.io/badge/PHP-8.1%2B-blue.svg)](https://php.net)

> A clean and modern video management system I built using Laravel 11 and Bunny.net for streaming. Upload videos, organize them in collections, and stream globally with CDN delivery.

## ✨ What it does

- � **Upload videos** - Support for MP4, AVI, MOV, WMV, FLV, WebM (up to 1GB)
- 🌍 **Global streaming** - Fast video delivery through Bunny.net's CDN
- 📁 **Collections** - Organize videos by user with auto-generated names
- 🎨 **Clean interface** - Bootstrap 5 UI that works on all devices
- 🔍 **Search & filter** - Find videos quickly with advanced filters
- � **Responsive design** - Works perfectly on desktop and mobile

## � Quick Setup

### Requirements
- PHP 8.1+
- Laravel 11.x
- Bunny.net account

### Installation
```bash
git clone https://github.com/noursallam/laravel-bunny-video-management.git
cd laravel-bunny-video-management
composer install
cp .env.example .env
php artisan key:generate
```

### Configure Bunny.net
Add your credentials to `.env`:
```env
BUNNY_API_KEY=your_api_key_here
BUNNY_LIBRARY_ID=your_library_id
BUNNY_LIBRARY_NAME=your_library_name
BUNNY_COLLECTION_ID=your_collection_id
BUNNY_COLLECTION_NAME=your_collection_name
```

### Run
```bash
php artisan migrate
php artisan serve
```

Visit `http://localhost:8000` 🎉

## 🔑 Bunny.net Setup Guide

### Getting Your API Credentials

1. **Sign up for Bunny.net**
   - Visit [bunny.net](https://bunny.net) and create an account
   - Navigate to the Video Streaming section

2. **Create a Video Library**
   - Go to "Stream" → "Video Libraries"
   - Click "Add Video Library"
   - Name it according to your needs (e.g., "MPS")
   - Note the Library ID from the library details

3. **Create a Collection**
   - Within your library, go to "Collections"
   - Create a new collection (e.g., "test" for testing)
   - Note the Collection ID (GUID format)

## 🔧 Getting Bunny.net Ready

1. **Sign up** at [bunny.net](https://bunny.net)
2. **Create a Video Library** in the Stream section
3. **Create a Collection** within your library
4. **Get your API key** from Account Settings
5. **Add credentials** to your `.env` file

## 🎮 How to Use

### Upload Videos
- Go to `/videos/create`
- Drag & drop your video file
- Add title/description (optional)
- Click upload and wait for processing

### Browse Videos
- Visit `/videos` to see all videos
- Use search/filter options
- Switch between grid/list view
- Click videos to watch them

### Manage Collections  
- Go to `/collections`
- Create new collections with user IDs
- Upload videos directly to collections
- Organize your content better

## 🏗️ Architecture Overview

## 💻 Tech Stack

**Backend:**
- Laravel 11 (PHP 8.1+)
- Bunny.net API integration
- SQLite database

**Frontend:**
- Bootstrap 5
- Blade templates
- Responsive design

**Key Files:**
- `VideoController.php` - Handles all video operations
- `BunnyVideoService.php` - Integrates with Bunny.net API
- Video views in `resources/views/videos/`

## 📱 Routes Available

| Page | URL | What it does |
|------|-----|--------------|
| Home | `/` | Welcome page |
| Dashboard | `/dashboard` | Main overview |
| Videos | `/videos` | Browse all videos |
| Upload | `/videos/create` | Upload new videos |
| Collections | `/collections` | Manage collections |

Quick links: `/upload` and `/library` work too!
   - **Failed** (5): Processing error

## � Quick Help

**Having issues?**
- Check your `.env` file has the right Bunny.net credentials
- Make sure file permissions are correct: `chmod 755 storage/`
- Enable debug mode: `APP_DEBUG=true` 
- Check logs: `storage/logs/laravel.log`

## 👤 About Me

Hi! I'm **Nour Sallam** and I built this video streaming system.

- 🔗 GitHub: [@noursallam](https://github.com/noursallam)
- 📧 Feel free to reach out for questions or collaborations!

## 📝 License

MIT License - use it however you want!

## ⭐ Support

If this helped you, please give it a star! ⭐

---

**Made with ❤️ by Nour Sallam**

## 🐛 Troubleshooting

### Common Issues

#### Upload Failures
```bash
# Check file permissions
chmod 755 storage/
chmod -R 755 storage/logs/

# Verify PHP upload limits
php -i | grep upload_max_filesize
php -i | grep post_max_size
```

#### API Connection Issues
```bash
# Test Bunny.net API connectivity
php artisan tinker
>>> $service = new App\Services\BunnyVideoService();
>>> $result = $service->getCollections();
>>> dd($result);
```

#### Debug Configuration
Enable debug mode in `.env`:
```env
APP_DEBUG=true
LOG_LEVEL=debug
```

### Error Logs
Monitor Laravel logs for detailed error information:
```bash
tail -f storage/logs/laravel.log
```

## 📊 Performance Features

### Bunny.net CDN Benefits
- **Global Distribution**: 100+ edge locations worldwide
- **Adaptive Streaming**: Automatic quality adjustment based on connection
- **Fast Delivery**: Sub-second video start times
- **Bandwidth Optimization**: Efficient compression algorithms

### Laravel Optimizations
```bash
# Production optimizations
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan optimize
```

## 🧪 Testing

### Manual Testing Checklist
- [ ] Video upload functionality
- [ ] Collection creation and management
- [ ] Video playback across different devices
- [ ] Responsive design validation
- [ ] Error handling scenarios

### Debugging Tools
- Enable debug mode: `APP_DEBUG=true`
- Check logs: `storage/logs/laravel.log`
- Monitor Bunny.net dashboard for API calls
- Use browser dev tools for frontend debugging

## 🚀 Deployment

### Production Setup
1. Set `APP_DEBUG=false` for security
2. Configure production database (MySQL/PostgreSQL)
3. Set up SSL certificates
4. Configure web server (Nginx/Apache)
5. Set up process monitoring
6. Implement backup strategy

### Docker Deployment (Optional)
```dockerfile
FROM php:8.1-fpm
COPY . /var/www/html
RUN composer install --no-dev --optimize-autoloader
EXPOSE 8000
CMD ["php", "artisan", "serve", "--host=0.0.0.0"]
```

## 🤝 Contributing

We welcome contributions! Please follow these steps:

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/amazing-feature`)
3. Commit your changes (`git commit -m 'Add amazing feature'`)
4. Push to the branch (`git push origin feature/amazing-feature`)
5. Open a Pull Request

### Development Guidelines
- Follow PSR-12 coding standards
- Write descriptive commit messages
- Add comments for complex logic
- Test new features thoroughly
- Update documentation as needed

## � License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 👨‍💻 Author & Copyright

**Nour Sallam**
- GitHub: [@noursallam](https://github.com/noursallam)
- Profile: [https://github.com/noursallam](https://github.com/noursallam)

© 2025 Nour Sallam. All rights reserved.

## 🙏 Acknowledgments

- [Laravel Framework](https://laravel.com) - The elegant PHP framework
- [Bunny.net](https://bunny.net) - Global video streaming platform
- [Bootstrap](https://getbootstrap.com) - Frontend CSS framework
- [Font Awesome](https://fontawesome.com) - Icon library

## 📞 Support

For support and questions:
- Open an [Issue](https://github.com/noursallam/laravel-bunny-video-management/issues)
- Check the [Documentation](https://github.com/noursallam/laravel-bunny-video-management/wiki)
- Review [Bunny.net API Documentation](https://docs.bunny.net)
- Review [Laravel Documentation](https://laravel.com/docs)

## 📚 Additional Resources

- [Bunny.net Video API Guide](https://docs.bunny.net/reference/video-streaming-api)
- [Laravel Blade Templates](https://laravel.com/docs/blade)
- [Bootstrap Components](https://getbootstrap.com/docs/5.3/components/)

---

⭐ **Star this repository if you find it helpful!**

**Built with ❤️ using Laravel and Bunny.net**