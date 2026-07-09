#!/bin/bash

echo "Copying 3D icons to project..."

# Source directory (Agent's brain directory)
SRC_DIR="/Users/chewathassana/.gemini/antigravity-ide/brain/5480aebc-33f2-4552-9440-37bf108a060e"

# Destination directory (Project assets)
DEST_DIR="/Applications/XAMPP/xamppfiles/htdocs/04_Education_Exam/new_book2026/fundamental_physics_handout/assets/images/icons"

# Ensure destination exists
mkdir -p "$DEST_DIR"

# Copy and rename files
cp "$SRC_DIR/nav_book_icon_1783439082487.png" "$DEST_DIR/nav_book.png"
cp "$SRC_DIR/nav_ar_icon_1783439108636.png" "$DEST_DIR/nav_ar.png"
cp "$SRC_DIR/nav_ai_icon_1783439118459.png" "$DEST_DIR/nav_ai.png"
cp "$SRC_DIR/nav_portal_icon_1783439221732.png" "$DEST_DIR/nav_portal.png"

echo "✅ All icons have been copied successfully!"
echo "You can now check your website."
