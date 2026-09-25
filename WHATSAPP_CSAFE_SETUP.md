# CyberShield WhatsApp / External .csafe Sharing

This package adds two secure .csafe receiving flows.

## A. Same-company employee receives .csafe through WhatsApp

1. Receiver must already have their own active **Download Only** approval for the same file.
2. Receiver logs into CyberShield.
3. Go to **My Requests** -> **Open Received .csafe**.
4. Upload the received .csafe file.
5. Enter the receiver's own CyberShield access key.
6. CyberShield validates:
   - logged-in employee
   - receiver's own active FileShare
   - Download Only permission
   - access period
   - package file ID
   - encrypted payload hash
   - receiver's own access key
7. Protected Viewer opens.
8. Because this is Internal + Download Only, the existing Download Original button remains available.

A sender's employee key is NOT accepted as a replacement for the receiver's own authorization.

## B. Company outsider receives .csafe through WhatsApp

1. Authorized employee opens the Internal file successfully in Protected Viewer.
2. Click **Generate External Share Key**.
3. CyberShield sends a separate `CS-EXT-...` key to the employee's registered email.
4. Employee sends the encrypted .csafe through WhatsApp.
5. Employee sends the External Share Key separately.
6. Outsider opens `/external-share`.
7. Outsider uploads the .csafe and enters the external key.
8. CyberShield validates the key, source share, expiry, Internal classification and ciphertext.
9. Outsider gets Protected Viewer only.
10. Outsider does NOT get Download Original.

## Confidential files

Confidential files remain View Only and cannot generate an External Share Key.

## Installation

Copy every file in the ZIP to the matching project path.

Then run:

```powershell
php artisan migrate
php artisan route:clear
php artisan view:clear
php artisan config:clear
php artisan optimize:clear