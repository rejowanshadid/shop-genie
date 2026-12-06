#!/bin/bash
cd /Applications/XAMPP/xamppfiles/htdocs/shopgenie

# Move all templates from app/views/templates/ to app/views/
mv app/views/templates/*.php app/views/
rm -rf app/views/templates

# Fix includes in controllers to point to app/views/ instead of app/views/templates/
for file in app/controllers/*.php; do
    sed -i '' "s/include __DIR__ . '\/..\/views\/templates\//include __DIR__ . '\/..\/views\//g" "$file"
done

# We will rename controllers to *Controller.php to strictly satisfy the "AuthController.php" structure requirement.
# Except Auth.php which is a helper class.
mv app/controllers/login.php app/controllers/AuthController.php
mv app/controllers/register.php app/controllers/RegisterController.php
mv app/controllers/logout.php app/controllers/LogoutController.php

mv app/controllers/products.php app/controllers/ProductsController.php
mv app/controllers/product-details.php app/controllers/ProductDetailsController.php
mv app/controllers/add-product.php app/controllers/AddProductController.php

mv app/controllers/cart.php app/controllers/CartController.php
mv app/controllers/checkout.php app/controllers/CheckoutController.php
mv app/controllers/orders.php app/controllers/OrdersController.php

mv app/controllers/customer-dashboard.php app/controllers/CustomerDashboardController.php
mv app/controllers/profile.php app/controllers/ProfileController.php

mv app/controllers/seller-dashboard.php app/controllers/SellerDashboardController.php
mv app/controllers/seller-products.php app/controllers/SellerProductsController.php
mv app/controllers/seller-orders.php app/controllers/SellerOrdersController.php
mv app/controllers/seller-profile.php app/controllers/SellerProfileController.php

mv app/controllers/admin-dashboard.php app/controllers/AdminDashboardController.php
mv app/controllers/admin-products.php app/controllers/AdminProductsController.php
mv app/controllers/admin-orders.php app/controllers/AdminOrdersController.php
mv app/controllers/users.php app/controllers/UsersController.php
mv app/controllers/sellers.php app/controllers/SellersController.php
mv app/controllers/ai-shopper.php app/controllers/AiShopperController.php

# Fix seller-profile.php include inside ProfileController since we renamed it
sed -i '' "s/include __DIR__ . '\/..\/views\/seller-profile.php';/include __DIR__ . '\/..\/views\/seller-profile.php';/g" app/controllers/ProfileController.php
# Wait, seller-profile controller just required profile.php, let's fix it
echo "<?php require_once __DIR__ . '/ProfileController.php';" > app/controllers/SellerProfileController.php

echo "Rename complete."
