# Guitar_Web_App
This is a hobby/casual project that is intended as a fullstack web interface with a database backend.
It's a little loose and dirty, but if it works it works.

## Features
1. <u>Transaction Manager</u> - View outstanding and incomplete work with clients, as well as a job page to view relevent info
2. <u>Inventory Manager</u> - Track stocked components, their cost at retail, wholesale (vendor), and client charge
3. <u>Client Catalog</u> -  Display and alter info about each client and relevant transactions
4. <u>Job Catalog</u> - View types of jobs available, and provide relevant statistics
5. <u>Item History</u> - View the  work history of a given item with previous transactions

## Usage
1. Download and run Apache web server and mySQL through Xampp https://www.apachefriends.org/download.html
2. Import db schema at [http://localhost/phpmyadmin/](http://localhost/phpmyadmin/)
3. move /dev, /frontend, /pages, /tools, and index.html to htdocs folder where Xampp was installed, C:\xampp\htdocs by default. Everything in this folder is locally accessiable through Apache.
4. go to "localhost" in a local browser and it should direct to index.html and show you the interface.

### DISCLAIMER: This is strictly a hobby project and security is not a current focus. Host at your own risk.