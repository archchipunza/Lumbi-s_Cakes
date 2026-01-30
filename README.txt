# Lumbi's Cakes - Website Documentation

## Overview
Lumbi's Cakes is a custom cake shop website built with a custom PHP framework. 
The website features a glass morphism UI design with semi-transparent elements 
over a fixed background image (backgrounds.jpg). The site allows customers to browse 
cake options, place orders, and make payments online.

## Table of Contents
1. Project Structure
2. Technology Stack
3. Installation & Setup
4. Database Structure
5. Payment System (Stripe)
6. Email System (Brevo)
7. UI Design & Implementation
8. Common Tasks & Troubleshooting
9. Maintaining & Updating the Site
10. API Reference & Integration Details

## 1. Project Structure
The project follows an MVC architecture pattern:

/assets             - Static files (CSS, JS, images)
  /images           - Site images, including cake product photos
  /css              - Stylesheets including the glass morphism effects
  /js               - JavaScript files for client-side functionality
/database           - Database schema and migrations
/public             - Publicly accessible files, entry point to application
/src                - Source code
  /Core             - Framework core classes (Database, Session, Mailer, etc.)
  /Controllers      - Application controllers (CakesController, CartController, etc.)
  /Models           - Data models
/templates          - View templates
  /cart             - Cart page templates
  /checkout         - Checkout and payment templates
/logs               - Log files for debugging (emails, errors, etc.)
/cakes              - Additional cake images directory
/vendor             - Third-party dependencies (Stripe, Brevo, etc.)
/vendor             - Third-party libraries (Composer dependencies)

## 2. Technology Stack
- PHP 7.4+ (Custom MVC framework)
- MySQL 5.7+ Database
- HTML5/CSS3/JavaScript
- Stripe API v2023-10-16 for payment processing
- Brevo API v3.0 for transactional emails
- Glass morphism UI design with RGBA backgrounds and blur effects
- Session-based cart management
- PDO for database connectivity with prepared statements
- Composer for dependency management

## 3. Installation & Setup

### Requirements
- PHP 7.4 or higher
- MySQL 5.7 or higher
- Apache/Nginx web server
- Composer (dependency management)
- XAMPP (recommended for local development)

### Installation Steps
1. Clone the repository to your local environment:
   ```bash
   git clone https://github.com/yourusername/lumbis-cakes.git
   cd lumbis-cakes
   ```

2. Install dependencies:
   ```bash
   composer install
   ```

3. Create a MySQL database:
   ```sql
   CREATE DATABASE lumbies_cakes CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
   ```

4. Import the database schema:
   ```bash
   mysql -u root -p lumbies_cakes < database/schema.sql
   ```

5. Configure your .env file with database credentials and API keys
6. Set appropriate permissions:
   ```bash
   chmod -R 755 public/
   chmod -R 777 logs/
   ```

7. Point your web server to the `/public` directory
8. For XAMPP users, create a virtual host or place the project in the htdocs directory

### Environment Configuration
Copy `.env.example` to `.env` and update the configuration:

```
# Database Configuration
DB_HOST=localhost    # Use 127.0.0.1 if localhost doesn't work
DB_NAME=lumbies_cakes
DB_USER=root
DB_PASS=your_password_if_any

# Stripe Configuration
STRIPE_PUBLIC_KEY=pk_test_your_public_key
STRIPE_SECRET_KEY=sk_test_your_secret_key

# Application Settings
APP_NAME="Lumbi's Cakes"
APP_ENV=development  # Change to production for live site
APP_URL=http://localhost/Lumbi's_Cakes/public
APP_SECRET=your_app_secret_key

# Email Configuration
MAIL_HOST=localhost
MAIL_PORT=25
MAIL_USERNAME=
MAIL_PASSWORD=
MAIL_FROM_ADDRESS=your_email@example.com
MAIL_FROM_NAME="Lumbi's Cakes"
MAIL_FORCE_SENDING=true

# Brevo API Configuration
BREVO_API_KEY=your_brevo_api_key
BREVO_SENDER_EMAIL=your_sender_email@example.com
BREVO_SENDER_NAME="Lumbi's Cakes"
```

### URL Configuration
Because the folder name contains an apostrophe (`Lumbi's_Cakes`), there may be path issues. Always use double quotes for URLs containing apostrophes, not single quotes with escaping.

## 4. Database Structure
The database consists of the following tables:

- users - Stores user accounts
- products - Stores cake products
- orders - Stores customer orders
- order_items - Maps products to orders
- custom_orders - Stores custom cake orders
- cart_items - Stores the user's shopping cart

## 5. Payment System (Stripe)
The website uses Stripe for payment processing:

### How It Works
1. Customer enters payment information on the checkout page
2. Stripe.js securely collects card details without them touching our server
3. A payment token is generated and submitted to our server
4. `CheckoutController::processPayment()` processes the payment server-side
5. The Stripe PHP SDK creates a charge using the token
6. Order confirmation emails are sent on successful payment
7. Customer is redirected to success page

### Stripe Configuration
- Public Key (for frontend): Set in `.env` as `STRIPE_PUBLIC_KEY`
- Secret Key (for backend): Set in `.env` as `STRIPE_SECRET_KEY`

### Key Implementation Details
- Payment amounts are converted to integers using `intval(round($total * 100))` before being sent to Stripe
- The checkout form in `/templates/checkout/index.php` implements Stripe Elements for secure card input
- Currency is set to PLN (Polish Złoty) but can be changed in `CheckoutController.php`
- Order details are sent to Stripe as metadata for reference
- Proper error handling ensures failed payments are gracefully handled
- Idempotency keys prevent duplicate charges if network errors occur

### Code Example: Creating a Charge with Stripe
```php
// Set Stripe API key
\Stripe\Stripe::setApiKey($_ENV['STRIPE_SECRET_KEY']);

// Create a charge
$charge = \Stripe\Charge::create([
    'amount' => intval(round($total * 100)), // Convert to cents and ensure integer
    'currency' => 'pln',
    'description' => $orderDescription,
    'source' => $stripeToken, // Token from Stripe.js
    'receipt_email' => $email,
    'metadata' => [
        'order_id' => $orderId,
        // Additional order metadata
    ]
]);
```

### Testing Stripe Integration
- Use Stripe test mode for development (test keys start with pk_test_ and sk_test_)
- Test credit cards:
  - Success: 4242 4242 4242 4242 (any future date, any CVC)
  - Declined: 4000 0000 0000 0002
  - 3D Secure: 4000 0000 0000 3220
- Test the entire payment flow including error scenarios
- View transactions in the Stripe dashboard at https://dashboard.stripe.com/test/payments

### Webhook Integration (Future Enhancement)
For future development, consider adding Stripe webhooks to handle:
- Payment intents
- Subscription management
- Dispute handling
- Payment failure notifications

## 6. Email System (Brevo)
Transactional emails are sent using the Brevo API (formerly Sendinblue):

### Brevo Configuration
- API Key: Set in `.env` as `BREVO_API_KEY`
- Sender Email: Set in `.env` as `BREVO_SENDER_EMAIL`
- Sender Name: Set in `.env` as `BREVO_SENDER_NAME`

### Email Functionality
- Order confirmations are sent to both the customer and store owner
- Email templates are generated in `Mailer::generateCustomerEmailContent()` and `Mailer::generateOwnerEmailContent()`
- Emails are sent via `Mailer::sendOrderConfirmation()` -> `sendEmail()` -> `sendViaBrevo()`
- Email HTML is stored in the code, not as separate template files
- Fallback to traditional PHP mail() function if Brevo is unavailable

### Brevo API Implementation
```php
private function sendViaBrevo($to, $subject, $body) {
    // Create API configuration
    $config = new \Brevo\Client\Configuration();
    $config->setApiKey('api-key', $this->apiKey);
    
    // Create API instance
    $apiInstance = new \Brevo\Client\Api\TransactionalEmailsApi(
        new \GuzzleHttp\Client(),
        $config
    );
    
    // Create email message
    $sendSmtpEmail = new \Brevo\Client\Model\SendSmtpEmail();
    $sendSmtpEmail->setSender([
        'name' => $this->fromName,
        'email' => $this->fromEmail
    ]);
    $sendSmtpEmail->setTo([['email' => $to]]);
    $sendSmtpEmail->setSubject($subject);
    $sendSmtpEmail->setHtmlContent($body);
    
    // Send the email
    try {
        $result = $apiInstance->sendTransacEmail($sendSmtpEmail);
        return true;
    } catch (\Exception $e) {
        error_log('Brevo API Exception: '.$e->getMessage());
        return false;
    }
}
```

### Robust Error Handling
- Try/catch blocks ensure app stability even if email sending fails
- All email attempts are logged regardless of success/failure
- Email content is saved to disk as a fallback

### Email Debugging
- All emails are logged to the server error log file
- Complete email content is saved to `/logs/emails/` for debugging
- File naming convention: `{timestamp}_{to}_{subject}.html`
- Set `MAIL_FORCE_SENDING=true` in `.env` to force email sending even in development

### Brevo Dashboard
Monitor email deliverability, opens, and clicks in the Brevo dashboard:
https://app.brevo.com/

### Testing Email Functionality
- Use a test email address that you control
- Check both the email inbox and the `/logs/emails/` directory
- Verify HTML formatting renders correctly in different email clients

## 7. UI Design & Implementation

### Glass Morphism Design
The website features a modern glass morphism UI design with the following key elements:

- Semi-transparent elements with rgba() backgrounds (typically rgba(255,255,255,0.7))
- Backdrop filters for blur effects (backdrop-filter: blur(10px))
- Subtle border radius on cards and containers
- Light border effects to enhance the glass look
- Fixed background image (backgrounds.jpg) that shows through the glass elements

### CSS Implementation
```css
/* Example of the glass effect CSS */
.glass-card {
  background: rgba(255, 255, 255, 0.7);
  backdrop-filter: blur(10px);
  -webkit-backdrop-filter: blur(10px);
  border-radius: 10px;
  border: 1px solid rgba(255, 255, 255, 0.18);
  box-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.37);
}
```

### Key UI Components
- Cake product cards with glass effect
- Navigation menu with semi-transparency
- Modal popups with glass background
- Form elements with subtle glass styling
- Footer with glass effect

### Responsive Design
- The site is fully responsive with breakpoints at:
  - Mobile: 576px and below
  - Tablet: 577px to 991px
  - Desktop: 992px and above
- Images resize appropriately on different devices
- Glass effects are maintained across all screen sizes

### Image Handling
- Product images are stored in `/assets/images/cakes/`
- Background image is stored at the root as `backgrounds.jpg`
- The `CakesController::formatImagePath()` method ensures correct image path formatting

## 8. Common Tasks & Troubleshooting

### Adding New Cake Products
1. Insert a new record into the `products` table:
   ```sql
   INSERT INTO products (name, description, price, category, image_url) VALUES
   ('New Cake Name', 'Cake description here', 29.99, 'regular', '/assets/images/cakes/new-cake.jpg');
   ```
2. Upload the cake image to `/assets/images/cakes/`
3. Clear browser cache to see the new product

### Fixing Image Path Issues
- Image paths may have issues with apostrophes in folder names
- Always use double quotes for paths containing apostrophes
- The `CakesController::formatImagePath()` method ensures correct formatting
- Check for double slashes in paths that may break image loading

### Database Connection Issues
- Check the credentials in your `.env` file
- Verify that the database exists and is accessible
- Try using `127.0.0.1` instead of `localhost` as the host
- For XAMPP users, ensure MySQL service is running
- Check permission issues with database user

### Payment Processing Issues
- Verify that your Stripe API keys are correct
- Check that amount calculations are properly formatted as integers
  - Look for the `intval(round($total * 100))` call in `CheckoutController.php`
- Review the server logs for Stripe API errors
- Test with Stripe's test card numbers
- Ensure SSL is properly configured for production

### Email Sending Issues
- Verify that your Brevo API key is correct and not expired
- Check if emails are being logged to the `/logs/emails/` directory
- Review the server logs for Brevo API errors
- Ensure your Brevo account has sufficient email credits
- Check if your sending domain is verified in Brevo

### Apostrophe in URL Path Issues
- If you encounter issues with the apostrophe in 'Lumbi's_Cakes':
  - Use double quotes for all file paths
  - URL encode the apostrophe in URLs (%27)
  - For JavaScript, ensure proper escaping

## 9. Maintaining & Updating the Site

### Code Maintenance
- Follow the MVC pattern when adding new features
- Place controller logic in `/src/Controllers/`
- Place data processing logic in `/src/Core/` or `/src/Models/`
- Place templates in `/templates/`
- Comment your code thoroughly

### Version Control
- Use git for version control
- Create feature branches for new features
- Use descriptive commit messages
- Test before merging to main branch

### Updating Dependencies
- Run `composer update` to update all dependencies
- For targeted updates: `composer update vendor/package`
- Review changelog of updated packages
- Test thoroughly after dependency updates
- Update Stripe and Brevo SDKs carefully

### Adding New Features
1. Plan the feature scope and requirements
2. Create necessary database tables/columns
3. Add models/controllers as needed
4. Create templates for any new views
5. Update navigation and links
6. Test thoroughly before deployment

### Security Considerations
- Keep Stripe and Brevo API keys secure and rotate periodically
- Use HTTPS in production
- Regularly update dependencies for security patches
- Process payments server-side, never client-side
- Validate all user inputs using prepared statements
- Implement CSRF protection for forms
- Practice principle of least privilege for database users

### Performance Optimization
- Optimize images before uploading (use WebP format when possible)
- Consider adding caching for frequently accessed pages
- Minimize database queries by combining related operations
- Use database indexes for frequently queried columns
- Enable HTTP caching for static assets
- Consider using a CDN for production

## 10. API Reference & Integration Details

### Stripe API Reference
- **Documentation**: https://docs.stripe.com/api
- **PHP SDK**: https://github.com/stripe/stripe-php
- **Current Version**: v10.19.0 (2023-10-16)
- **Authentication**: API Key based
- **Integration Files**:
  - `/src/Controllers/CheckoutController.php` - Main payment processing
  - `/templates/checkout/index.php` - Payment form with Stripe.js

### Brevo API Reference
- **Documentation**: https://developers.brevo.com/docs
- **PHP SDK**: https://github.com/getbrevo/brevo-php
- **Current Version**: v3.0.0
- **Authentication**: API Key based
- **Integration Files**:
  - `/src/Core/Mailer.php` - Email sending functionality
  - `/src/Controllers/CheckoutController.php` - Order confirmation emails

### Database Schema Reference
- **Main Schema File**: `/database/schema.sql`
- **Key Tables**:
  - `products` - Cake product information
  - `orders` - Customer order details
  - `order_items` - Line items in orders
  - `users` - User accounts
  - `cart_items` - Shopping cart data

### Session Management
- Session-based cart management
- Session helpers in `/src/Core/Session.php`
- Cart data stored in `$_SESSION['cart']`
- Flash messages for user notifications

## Contact & Support
For help or questions about this project, please contact the developer at:
lumbiscakes@gmail.com

For urgent assistance, contact: +1 (555) 123-4567

Last updated: April 10, 2025
