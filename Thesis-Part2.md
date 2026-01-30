## 1. INTRODUCTION

### 1.1 Background and Motivation

E-commerce has revolutionized how businesses operate in the digital age, providing unprecedented opportunities for growth and customer engagement. For small to medium-sized businesses in the food industry, particularly bakeries, an online presence is no longer optional but essential for survival and growth. Lumbi's Cakes, a custom cake shop located in Warsaw, Poland, identified the need for a comprehensive online platform to showcase their products, facilitate orders, and streamline payment and delivery processes.

The motivation behind this project stems from the recognition that bakery businesses face unique challenges in the e-commerce space. Unlike standard retail products, bakery items often require customization options, have short shelf lives, and need special handling for delivery. Additionally, the visual appeal of baked goods plays a critical role in purchasing decisions, necessitating a visually engaging and aesthetically pleasing website design.

The COVID-19 pandemic further highlighted the importance of having robust online ordering systems, as physical store visits declined dramatically, and consumers increasingly turned to online platforms for their shopping needs. This shift in consumer behavior accelerated the digital transformation of many businesses, including bakeries.

### 1.2 Problem Statement

Despite the growing need for specialized e-commerce solutions for bakery businesses, many existing platforms fail to address the specific requirements of this niche. Common problems include:

1. Inadequate support for product customization options, which are essential for custom cake orders
2. Limited integration capabilities with payment processors and email notification systems
3. Poor visual representation of products, which is crucial for food items
4. Complex checkout processes that lead to cart abandonment
5. Lack of responsive design for mobile users, who comprise a significant portion of online shoppers

This thesis addresses these challenges by developing a tailored e-commerce solution for Lumbi's Cakes that integrates secure payment processing via Stripe, automated email notifications through Brevo, and implements a visually engaging glass morphism UI design to enhance user experience.

### 1.3 Objectives

The primary objectives of this project are:

1. To design and implement a comprehensive e-commerce platform for a bakery business that facilitates both standard product purchases and custom cake orders
2. To integrate secure payment processing using the Stripe API, ensuring transactions are handled safely and efficiently
3. To implement an automated email notification system using the Brevo API for order confirmations and updates
4. To develop a visually appealing and responsive user interface utilizing modern glass morphism design principles
5. To ensure the system is scalable, maintainable, and secure through proper architecture and design patterns
6. To evaluate the system's performance, usability, and security through comprehensive testing

### 1.4 Scope and Limitations

The scope of this project encompasses:

- Development of a custom MVC framework in PHP to serve as the foundation of the application
- Implementation of user authentication and authorization systems
- Product catalog management with support for different cake categories
- Shopping cart functionality with session management
- Custom cake order form with various customization options
- Integration with Stripe API for payment processing
- Integration with Brevo API for transactional emails
- Responsive frontend design using glass morphism UI principles
- Database design and implementation using MySQL

Limitations of the current implementation include:

- No advanced analytics or reporting capabilities
- Limited inventory management features
- Absence of a comprehensive content management system for non-technical users
- No multi-language support
- Limited social media integration
- No dedicated mobile application, although the site is responsive

### 1.5 Thesis Structure

This thesis is structured as follows:

- Chapter 2 reviews relevant literature on e-commerce systems, MVC architecture, payment processing, email systems, and modern UI design principles
- Chapter 3 outlines the methodology used for the project's development
- Chapter 4 describes the system architecture and design
- Chapter 5 details the implementation of key components
- Chapter 6 presents testing procedures and evaluation results
- Chapter 7 concludes the thesis with a summary of findings and suggestions for future work

## 2. LITERATURE REVIEW

### 2.1 E-Commerce Systems

E-commerce systems have evolved significantly since their inception in the late 1990s. According to Laudon and Traver (2021), modern e-commerce platforms are characterized by their ability to provide personalized shopping experiences, seamless payment processing, and multi-channel integration. For specialty retailers like bakeries, these systems must be adaptable to unique product requirements.

Singh et al. (2020) highlighted that food e-commerce presents distinctive challenges compared to other retail sectors, particularly in terms of product presentation, customization options, and delivery logistics. The perishable nature of food items necessitates efficient order processing and fulfillment systems.

Research by Kim and Peterson (2017) demonstrated that trust is a critical factor in e-commerce success, especially for small businesses. This trust is built through secure payment systems, transparent policies, and reliable communication with customers, all of which were key considerations in developing the Lumbi's Cakes platform.

### 2.2 MVC Architecture in Web Development

Model-View-Controller (MVC) architecture has become a standard paradigm in web application development. As described by Freeman (2017), MVC separates an application into three interconnected components: the model (data and business logic), the view (user interface), and the controller (handles user input and system responses).

Leff and Rayfield (2001) established that MVC architecture offers significant advantages for web applications, including code reusability, separation of concerns, and easier maintenance. These benefits were particularly relevant for the Lumbi's Cakes project, where clear separation between data handling, business logic, and presentation was essential.

Modern implementations of MVC in PHP have evolved beyond the traditional pattern. According to Lockhart (2015), contemporary PHP frameworks implement variations of MVC that accommodate modern web development requirements, such as RESTful APIs and asynchronous processing. The custom MVC framework developed for this project draws on these principles while being tailored to the specific needs of an e-commerce bakery platform.

### 2.3 Payment Processing Systems

Secure payment processing is critical for e-commerce success. Research by Halaweh (2018) identified that perceived security significantly influences customers' willingness to complete online transactions. Integration with established payment processors like Stripe helps address these concerns by leveraging recognized security standards.

Stripe, founded in 2010, has become one of the leading payment processing platforms, handling billions of dollars in transactions annually. According to Stripe's documentation (2023), their API provides robust security features, including PCI compliance, fraud detection, and secure token-based processing that keeps sensitive card data off merchant servers.

Studies by Oney et al. (2017) demonstrated that streamlined checkout processes with minimal form fields and clear security indicators significantly reduce cart abandonment rates. These findings informed the payment implementation in the Lumbi's Cakes platform, where the Stripe Elements interface was utilized to create a frictionless yet secure checkout experience.

### 2.4 Email Notification Systems

Transactional emails play a crucial role in e-commerce operations. Research by Ellis-Chadwick and Doherty (2012) showed that order confirmations and shipping notifications significantly impact customer satisfaction and reduce support inquiries. The implementation of the Brevo API in this project addresses this need through automated, templated communications.

Brevo (formerly Sendinblue) offers specialized APIs for transactional emails that ensure deliverability and tracking. According to their documentation (Brevo, 2023), their system provides detailed analytics, template management, and high delivery rates, making it suitable for critical business communications like order confirmations.

Studies by Merisavo and Raulas (2004) concluded that personalized email communications enhance customer loyalty and repeat purchases. This principle informed the email design in the Lumbi's Cakes platform, where order confirmation templates include personalized details and product information.

### 2.5 Modern UI Design Principles

User interface design significantly impacts e-commerce success. Nielsen (2000) established that usability directly correlates with conversion rates in online stores. For specialty food retailers like bakeries, visual appeal is particularly important, as customers rely heavily on product imagery to make purchasing decisions.

Glass morphism, a relatively recent UI design trend, incorporates frosted glass-like elements with background blur effects and transparency. According to Cao (2021), this aesthetic creates depth and modernity while maintaining focus on key content. The implementation of glass morphism in the Lumbi's Cakes interface aligns with research by Norman (2004), which emphasized that aesthetic designs are perceived as easier to use, even if they offer no functional advantages over less appealing designs.

Responsive design remains essential for modern web applications. Studies by Google (2018) found that 53% of mobile users abandon sites that take longer than three seconds to load, and 79% of users who don't like what they find on one site will search for another site. These findings underscored the importance of implementing efficient, mobile-friendly designs for the Lumbi's Cakes platform.

### 2.6 Related Works

Several e-commerce platforms have addressed aspects of the challenges tackled in this project. WooCommerce, an e-commerce plugin for WordPress, offers extensive customization options and payment integrations but lacks specialized features for bakery businesses (WooCommerce, 2023). Similarly, Shopify provides robust e-commerce capabilities but requires significant customization to accommodate detailed product personalization.

In the bakery-specific domain, Bake.io (2022) offers specialized features for bakery management but lacks the visual appeal and customization flexibility needed for high-end custom cake shops. CakeSphere (2021) provides bakery-focused e-commerce solutions with good visual presentation but limited payment and email integration options.

This project builds upon these existing solutions while addressing their limitations through a custom-built platform tailored specifically for Lumbi's Cakes' unique requirements. The implementation combines the robustness of enterprise-grade payment and email systems with the specialized features needed for a custom cake business, all wrapped in a visually distinctive user interface.
