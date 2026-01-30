# E-COMMERCE BAKERY PLATFORM WITH INTEGRATED PAYMENT AND EMAIL SYSTEMS:
# A CASE STUDY OF LUMBI'S CAKES

*A thesis submitted in partial fulfillment of the requirements for the degree of*
**Bachelor of Science in Computer Engineering**

*Vistula University, Warsaw, Poland*
*Faculty of Engineering and Computer Science*
*April 2025*

## DECLARATION

I hereby declare that this thesis is my own work and effort and that it has not been submitted anywhere else for any award. Where other sources of information have been used, they have been acknowledged.

*Signature:* ________________________
*Date:* April 10, 2025

## ABSTRACT

This thesis presents the design, implementation, and evaluation of an e-commerce platform for a bakery business, Lumbi's Cakes, using modern web technologies and third-party service integrations. The platform implements a custom MVC (Model-View-Controller) architecture using PHP, with a glass morphism UI design for enhanced user experience. Key features include a product catalog, shopping cart functionality, secure payment processing via Stripe API (v2023-10-16), transactional email notifications through Brevo API (v3.0), and custom cake ordering capability.

The research addresses challenges in developing secure payment processing systems, implementing responsive design patterns, handling path issues with special characters in URLs, and ensuring proper data management with MySQL. The study also explores how modern UI design principles like glass morphism can enhance user engagement while maintaining accessibility.

Results demonstrate that the implemented solution successfully provides an intuitive user experience, secure payment processing, and reliable order management. Performance testing shows acceptable page load times and transaction processing speeds. The thesis concludes with recommendations for future enhancements, including potential implementation of a recommendation system, subscription services, and mobile application development.

**Keywords:** E-commerce, Payment Integration, Email System, PHP MVC Framework, Glass Morphism UI, Stripe API, Brevo API, Web Development, Computer Engineering

## TABLE OF CONTENTS

1. **INTRODUCTION**
   - 1.1 Background and Motivation
   - 1.2 Problem Statement
   - 1.3 Objectives
   - 1.4 Scope and Limitations
   - 1.5 Thesis Structure

2. **LITERATURE REVIEW**
   - 2.1 E-Commerce Systems
   - 2.2 MVC Architecture in Web Development
   - 2.3 Payment Processing Systems
   - 2.4 Email Notification Systems
   - 2.5 Modern UI Design Principles
   - 2.6 Related Works

3. **METHODOLOGY**
   - 3.1 System Requirements Analysis
   - 3.2 Design Approach
   - 3.3 Development Environment and Tools
   - 3.4 Implementation Process
   - 3.5 Testing Strategy
   - 3.6 Deployment Procedure

4. **SYSTEM ARCHITECTURE AND DESIGN**
   - 4.1 Overall System Architecture
   - 4.2 Database Design
   - 4.3 Application Structure
   - 4.4 UI/UX Design
   - 4.5 Security Design Considerations

5. **IMPLEMENTATION DETAILS**
   - 5.1 Core MVC Framework
   - 5.2 Product Catalog and Management
   - 5.3 Shopping Cart Implementation
   - 5.4 User Authentication and Authorization
   - 5.5 Custom Cake Order System
   - 5.6 Stripe Payment Integration
   - 5.7 Brevo Email System Integration
   - 5.8 Glass Morphism UI Implementation

6. **TESTING AND EVALUATION**
   - 6.1 Functional Testing
   - 6.2 Usability Testing
   - 6.3 Performance Testing
   - 6.4 Security Testing
   - 6.5 Results and Analysis

7. **CONCLUSION AND FUTURE WORK**
   - 7.1 Summary of Findings
   - 7.2 Limitations
   - 7.3 Future Enhancements
   - 7.4 Conclusion

8. **REFERENCES**

9. **APPENDICES**
   - Appendix A: Database Schema
   - Appendix B: API Documentation
   - Appendix C: User Manual
   - Appendix D: Code Samples
