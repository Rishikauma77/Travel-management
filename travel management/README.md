# Travel Management System

A comprehensive travel management website with hotel booking, flight reservation, and contact management features.

## Features

### Frontend
- **Responsive Design**: Mobile-first approach with modern UI/UX
- **Hotel Booking**: Search and book hotels with real-time availability
- **Flight Reservation**: Search and book flights with multiple airlines
- **Contact Form**: Multi-field contact form with validation
- **Pricing Plans**: Dynamic pricing display with plan comparison
- **White Label Solutions**: Customizable platform for businesses
- **Modern Animations**: Smooth transitions and scroll effects

### Backend
- **PHP API**: RESTful API endpoints for all functionality
- **MySQL Database**: Comprehensive database schema for travel management
- **Security**: Input validation and SQL injection prevention
- **Error Handling**: Comprehensive error handling and user feedback

## Installation

### Prerequisites
- XAMPP (Apache, MySQL, PHP)
- Web browser

### Setup Instructions

1. **Database Setup**:
   ```sql
   -- Import the database schema
   mysql -u root -p < database/schema.sql
   ```

2. **File Placement**:
   - Place all files in your XAMPP htdocs directory
   - Ensure the folder structure is maintained

3. **Configuration**:
   - Update database credentials in `database/init.php` if needed
   - Default configuration uses:
     - Host: localhost
     - Database: travel_management
     - Username: root
     - Password: (empty)

4. **Access**:
   - Open your browser and navigate to `http://localhost/travel management/`
   - The website should load with all functionality

## File Structure

```
travel management/
├── api/
│   ├── hotels.php          # Hotel booking API
│   ├── flights.php         # Flight reservation API
│   ├── contact.php         # Contact form API
│   └── pricing.php         # Pricing and offers API
├── css/
│   └── style.css           # Main stylesheet
├── database/
│   ├── schema.sql          # Database schema
│   └── init.php            # Database connection
├── js/
│   └── script.js           # JavaScript functionality
├── images/                 # Image assets (create this folder)
├── videos/                 # Video assets (create this folder)
├── index.html              # Main website file
└── README.md               # This file
```

## API Endpoints

### Hotels
- `GET /api/hotels.php` - Get all hotels
- `GET /api/hotels.php?id={id}` - Get hotel by ID
- `GET /api/hotels.php?search=1&location={location}&check_in={date}&check_out={date}&guests={number}` - Search hotels
- `POST /api/hotels.php` - Book hotel

### Flights
- `GET /api/flights.php` - Get all flights
- `GET /api/flights.php?id={id}` - Get flight by ID
- `GET /api/flights.php?search=1&departure={city}&arrival={city}&departure_date={date}&passengers={number}` - Search flights
- `POST /api/flights.php` - Book flight

### Contact
- `POST /api/contact.php` - Submit contact form
- `GET /api/contact.php` - Get all messages (admin)
- `PUT /api/contact.php` - Update message status

### Pricing
- `GET /api/pricing.php` - Get pricing plans
- `GET /api/pricing.php?offers=1` - Get offers and vouchers
- `GET /api/pricing.php?validate_voucher={code}` - Validate voucher
- `POST /api/pricing.php` - Apply voucher discount

## Database Schema

The database includes the following tables:
- `users` - Customer accounts
- `hotels` - Hotel information
- `hotel_bookings` - Hotel reservations
- `flights` - Flight information
- `flight_bookings` - Flight reservations
- `contact_messages` - Contact form submissions
- `pricing_plans` - Pricing plans
- `offers_vouchers` - Promotional offers

## Features Overview

### Homepage
- Hero section with video background
- Why choose online reservation section
- Hotel and flight booking forms
- About us section
- White label solutions
- Product highlights
- Pricing plans
- Contact form

### Hotel Booking
- Search by location, dates, and guest count
- Real-time availability checking
- Hotel details with ratings and amenities
- Booking functionality

### Flight Booking
- Search by departure/arrival cities and dates
- Multiple airline support
- Seat class selection
- Flight details and pricing

### Contact Form
- Multi-field form with validation
- Name, email, phone, country, state, subject, message
- Email notifications
- Database storage

### Pricing Plans
- Dynamic pricing display
- Plan comparison
- Feature lists
- Popular plan highlighting

## Customization

### Styling
- Modify `css/style.css` for custom styling
- Color scheme can be changed via CSS variables
- Responsive breakpoints can be adjusted

### Functionality
- Add new API endpoints in the `api/` folder
- Modify JavaScript in `js/script.js`
- Update database schema as needed

### Content
- Update HTML content in `index.html`
- Add new sections or modify existing ones
- Update images and videos in respective folders

## Browser Support

- Chrome (latest)
- Firefox (latest)
- Safari (latest)
- Edge (latest)
- Mobile browsers

## Security Notes

- All user inputs are validated and sanitized
- SQL injection prevention using prepared statements
- XSS protection with proper output escaping
- CSRF protection recommended for production

## License

This project is open source and available under the MIT License.

## Support

For support or questions, please contact us through the contact form on the website or email us at info@travelmanagement.com.


