# Email Form

A mini-project built with pure PHP featuring a contact form.

## Features

* The "Name" field is optional
* The "Email" field is required
* The "Message" field is optional
* Server-side email validation
* Error message display
* Sending an email
* CSRF token form protection
* PRG pattern to prevent duplicate form submissions after page refresh

## Configuration

In the `app/config.php` file, specify the sender email:

```php
'from_email' => 'info@your-domain.com',
```
