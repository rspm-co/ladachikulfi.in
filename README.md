# ladachikulfi.in
## Hostinger deployment

Serve the project root as public_html with PHP 8.2 or newer and pdo_mysql.
Enable SSL and force HTTPS in hPanel. Place ladachi-db.php one level above public_html.
Keep that file private and outside Git. Its contents should follow this example.

```php
<?php
return ['host' => 'localhost', 'password' => 'REPLACE_WITH_DATABASE_PASSWORD'];
```

The database name and user are configured in includes/enquiry.php.
The first valid submission for each form creates its own table if the user has CREATE privileges.
Alternatively import contact.sql and franchise.sql through phpMyAdmin before launch.
Check contact_enquiries and franchise_enquiries in phpMyAdmin after testing both forms.
No email notifications are sent.
