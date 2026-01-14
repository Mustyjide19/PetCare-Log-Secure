**🐾 PetCare Log — Secure Web Application**

A secure PHP-based pet grooming visit management system built to demonstrate real-world web application security controls, including CSRF protection, XSS mitigation, SQL injection prevention, secure session handling, static analysis and automated unit testing.
This repository contains both insecure and secure implementations to show how vulnerabilities arise and how they are fixed.

**📂 Project Structure**


PetCare-Log-Secure/

├── insecure/       Vulnerable implementation

├── secure/         Secured implementation

└── unit-testing/   Automated security unit tests


**🔐 Security Features**

The secure version of the application includes:

CSRF token protection

Hardened session cookies using HttpOnly and SameSite

SQL injection prevention with prepared statements

XSS protection via output sanitisation and type safety

Server-side access control

Server-Side Request Forgery mitigation

Input validation and error handling

Static analysis using PHPStan

Automated unit testing


**🧪 Unit Testing**

The unit-testing folder contains PHPUnit test suites that validate critical security functionality, including:

CSRF token generation and verification

XSS sanitisation logic

Input validation and data handling


These tests ensure that the implemented security controls behave as expected..

**🛠 Tools Used**

PHP

MySQL

WAMP

PHPStan

PHPUnit

**🚀 What This Demonstrates**

This repository demonstrates the full secure development lifecycle:

identifying vulnerabilities

implementing secure coding fixes

verifying improvements using static analysis and automated testing

This reflects how security-focused web applications are built in practice.


