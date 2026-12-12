EEPL WEBSITE - CLEAN PROJECT STRUCTURE
=====================================

components/
  Home.php, About.php, Products.php, Gallery.php, Client.php, Contact.php
  Canonical source files for the six main navigation pages.

Products/
  Environmental-Solutions/
  Cleaning-Equipments/
  Bio-Degradable-Natural-Cleaning-Agents/
  Lawn-Garden-Equipments/
  Construction-Technology/
  Product detail PHP files are stored only in their collection folder.

Root files
  index.php                  Homepage entry point
  header.php, footer.php     Shared layout
  ecommerce-data.php         Product and collection catalogue data
  collection.php             Dynamic collection listing
  product-detail.php         Dynamic eCommerce product detail
  cart.php, checkout.php, wishlist.php
  send_email.php and home-send_email.php form handlers

assets/ contains the shared CSS, JS, fonts, images and documents.

Legacy duplicate root-level navigation wrappers, product wrappers, and the old
version snapshot folder have been removed. Shared assets use root-relative URLs
so pages nested under components/ and Products/ can load them.

Run locally from this folder: php -S localhost:8000
Open: http://localhost:8000/
