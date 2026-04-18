#!/bin/bash
# Build Tailwind CSS locally before deploying
# Usage: bash build.sh
# No Node.js needed on server — this runs on dev machine only

echo "Building Tailwind CSS..."
npx tailwindcss -i resources/css/app.css -o public/css/app.css --minify
echo "Done! public/css/app.css is ready to commit."
