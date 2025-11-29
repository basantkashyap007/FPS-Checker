# FPS Checker - Frame Rate Performance Testing Tool

A comprehensive, free online tool for monitoring and testing frame rate performance. Built with modern web technologies, no downloads required.

## Features

- **Real-time FPS Monitoring**: Monitor frame rate with multiple FPS options (30, 60, 120, 144, 240, 360)
- **TestUFO Tool**: Advanced motion and frame rate testing with multiple patterns
- **Frame Rate Display**: Visualize refresh rates with multiple display modes
- **Screen Resolution Detector**: Instantly detect your display specifications
- **Pixel Density Calculator**: Calculate PPI and display metrics
- **Monitor Specifications**: View detailed monitor capabilities
- **Fully Responsive**: Works on desktop, tablet, and mobile devices
- **Privacy First**: All testing happens locally, no data transmission
- **SEO Optimized**: Clean URLs, structured data, comprehensive metadata
- **No Dependencies**: Pure JavaScript, HTML, CSS, and PHP

## Project Structure

\`\`\`
fps-checker/
├── index.php                 # Homepage with FPS checker
├── about.php                # About page
├── contact.php             # Contact form page
├── privacy-policy.php      # Privacy policy
├── disclaimer.php          # Disclaimer
├── sitemap.xml            # XML sitemap for SEO
├── robots.txt             # Search engine instructions
├── .htaccess              # Apache configuration
├── common-header.php      # Shared header with meta tags
├── footer.php             # Shared footer
├── ads.php                # Centralized ads script
├── tools/
│   ├── index.php          # Tools directory listing
│   ├── testufo.php        # TestUFO tool
│   ├── frame-rate-display.php    # Frame rate display tool
│   ├── screen-resolution.php     # Resolution detector
│   ├── pixel-density.php         # PPI calculator
│   └── monitor-specs.php         # Monitor specifications
├── api/
│   └── send-contact.php   # Contact form handler
├── seo/
│   ├── schema.php         # JSON-LD schema generators
│   └── analytics.php      # Analytics configuration
├── config/
│   └── settings.php       # Application settings
├── assets/
│   ├── js/
│   │   ├── fps-checker.js         # Main FPS checker
│   │   ├── testufo.js             # TestUFO tool
│   │   ├── frame-rate-display.js  # Frame rate display
│   │   ├── screen-resolution.js   # Resolution tool
│   │   ├── pixel-density.js       # PPI calculator
│   │   ├── monitor-specs.js       # Monitor specs detector
│   │   ├── contact-form.js        # Form handler
│   │   ├── utils.js               # Utility functions
│   │   ├── mobile-menu.js         # Mobile navigation
│   │   └── analytics.js           # Analytics wrapper
│   └── css/
│       ├── reset.css        # CSS reset
│       ├── variables.css    # Design tokens
│       ├── typography.css   # Typography styles
│       ├── layout.css       # Layout utilities
│       ├── components.css   # Component styles
│       ├── pages.css        # Page-specific styles
│       └── responsive.css   # Responsive design
├── logs/                     # Application logs
└── README.md                # This file
\`\`\`

## Installation

### Requirements
- PHP 7.4 or higher
- Apache server with mod_rewrite enabled
- Modern web browser (Chrome, Firefox, Safari, Edge)

### Setup

1. Extract files to your web server directory
2. Ensure write permissions for `/logs` directory
3. Configure `.htaccess` for your server
4. Update `config/settings.php` with your settings
5. (Optional) Configure Google Analytics ID in settings
6. Visit your domain to start using FPS Checker

### Configuration

Edit `config/settings.php` to configure:
- Analytics IDs
- Admin email
- Database settings (for future features)
- Feature flags
- Debug mode

## Usage

### FPS Checker Tool
1. Select desired frame rate (30-360 FPS)
2. Set test duration (1-unlimited minutes)
3. Click "Start Test" to begin monitoring
4. View real-time statistics: current, average, min, and max FPS

### Other Tools
- **TestUFO**: Select test pattern, adjust speed, observe motion smoothness
- **Frame Rate Display**: Choose visualization mode (line, bar, gauge, number)
- **Screen Resolution**: Instantly view your display specifications
- **Pixel Density**: Calculate PPI by entering screen size and resolution
- **Monitor Specs**: View detected monitor capabilities

## Features for Developers

### Modular Architecture
- Each tool is self-contained in `/tools/` directory
- Easy to add new tools without affecting existing code
- Shared components in `common-header.php` and `footer.php`

### SEO Optimization
- Unique meta tags per page
- Canonical URLs
- Open Graph tags for social sharing
- JSON-LD structured data
- Semantic HTML5 markup
- XML sitemap and robots.txt

### Responsive Design
- Mobile-first approach
- Flexbox and CSS Grid layouts
- Touch-friendly interface
- Optimized for all device sizes

### Security
- Input validation and sanitization
- Security headers in .htaccess
- HTTPS support
- Protected sensitive files

### Performance
- Gzip compression enabled
- Browser caching configured
- Minified assets
- No external dependencies

## Adding New Tools

1. Create new file in `/tools/tool-name.php`
2. Include SEO metadata at top
3. Include `common-header.php` and `footer.php`
4. Create corresponding JavaScript in `/assets/js/tool-name.js`
5. Add tool to `/tools/index.php` listing
6. Update `sitemap.xml` with new URL

## Browser Support

- Chrome 90+
- Firefox 88+
- Safari 14+
- Edge 90+
- Mobile browsers (iOS Safari, Chrome Mobile)

## Performance Notes

### FPS Accuracy
- Uses requestAnimationFrame for accurate timing
- Measures actual render performance
- Results may vary based on system load

### Recommendations
- Close unnecessary browser tabs for accurate results
- Disable browser extensions during testing
- Ensure system is at normal operating temperature
- Run test multiple times for consistent results

## Privacy & Data

- All testing occurs locally in your browser
- No personal data collection
- No tracking cookies (optional analytics)
- Full compliance with GDPR/CCPA
- See privacy-policy.php for details

## Troubleshooting

### Low FPS Results
- Check CPU/GPU load with system monitor
- Close background applications
- Update graphics drivers
- Check display settings

### Tools Not Working
- Enable JavaScript in browser
- Clear browser cache
- Try different browser
- Check browser console for errors

### Contact Form Issues
- Verify PHP mail configuration
- Check logs/ directory for errors
- Ensure form fields are filled correctly

## Future Enhancements

Planned features:
- Database for test history
- User accounts and profiles
- Advanced analytics dashboard
- More motion test patterns
- Benchmark comparisons
- Export/share results
- API for third-party integration
- Mobile app version

## Contributing

We welcome feedback and suggestions! Please use the contact form to share:
- Bug reports
- Feature requests
- Performance improvements
- Design suggestions

## License

FPS Checker is free to use and distribute. See disclaimer.php for legal information.

## Support

Need help? Visit our [Contact Page](/contact.php) or email: support@fpschecker.com

---

**FPS Checker** - Free Frame Rate Performance Testing Tool
Built with HTML5, CSS3, JavaScript, and PHP
