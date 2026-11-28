#!/bin/sh
# Pack the theme into docs/rokla24.zip (the demo page installs it into WordPress from there).
set -e
cd "$(dirname "$0")/theme"
rm -f ../docs/rokla24.zip
find rokla24 -name .DS_Store -delete
zip -qr -X ../docs/rokla24.zip rokla24
echo "docs/rokla24.zip: $(du -h ../docs/rokla24.zip | cut -f1)"
