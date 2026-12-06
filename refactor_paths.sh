#!/bin/bash
cd /Applications/XAMPP/xamppfiles/htdocs/shopgenie

# Fix controllers requires/includes to use __DIR__
for file in app/controllers/*.php; do
    sed -i '' "s/require_once 'Auth.php';/require_once __DIR__ . '\/Auth.php';/g" "$file"
    sed -i '' "s/require_once '..\/models\//require_once __DIR__ . '\/..\/models\//g" "$file"
    sed -i '' "s/include '..\/views\/templates\//include __DIR__ . '\/..\/views\/templates\//g" "$file"
    sed -i '' "s/require_once 'profile.php';/require_once __DIR__ . '\/profile.php';/g" "$file"
done

# Fix template CSS/JS links
for file in app/views/templates/*.php; do
    sed -i '' 's/href="..\/views\/css\//href="app\/views\/css\//g' "$file"
    sed -i '' 's/src="..\/views\/js\//src="app\/views\/js\//g' "$file"
    
    # Fix a hrefs (except # and http)
    # We replace any href="page.php" with href="index.php?page=page"
    sed -i '' -E 's/href="([^#h][^"]*)\.php"/href="index.php?page=\1"/g' "$file"
    
    # Fix product details link with query param
    sed -i '' 's/product-details\.php?id=/index.php?page=product-details\&id=/g' "$file"
done

# Fix JS fetch and window.location calls
for file in app/views/js/*.js; do
    sed -i '' -E "s/fetch\('([^']+)\.php'/fetch('index.php?page=\1'/g" "$file"
    sed -i '' -E "s/window.location.href='([^']+)\.php'/window.location.href='index.php?page=\1'/g" "$file"
    sed -i '' "s/product-details\.php?id=/index.php?page=product-details\&id=/g" "$file"
done
echo "Path replacements done."
