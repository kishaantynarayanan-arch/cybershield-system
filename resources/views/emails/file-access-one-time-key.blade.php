<x-mail::message>

# CyberShield File Access Approved

Hello {{ $employee->name }},

Your request to access the following protected document has been approved.

**File:** {{ $file->file_name }}

**Permission:**  
{{ $share->permission === 'download'
    ? 'Download Only'
    : 'View Only'
}}

**Access Expires:**  
{{ $share->expiry_date
    ? $share->expiry_date->format('d M Y, h:i A')
    : 'No expiry date specified'
}}

---

## One-Time Access Key

<x-mail::panel>
# {{ $oneTimeKey }}
</x-mail::panel>

Enter this key when CyberShield asks you to unlock your approved access.

### Security Rules

- **View Only** permission allows viewing inside CyberShield only.
- **Download Only** permission allows downloading only the encrypted `.csafe` package.
- Download permission does not automatically grant View permission.
- The `.csafe` package does not include the real AES file key.
- Forwarding the `.csafe` package through WhatsApp, email, USB, or another app does not expose the original plaintext document.
- Another employee must receive their own approved CyberShield access.
- If the one-time access key is entered incorrectly, it becomes invalid immediately.
- Do not share this access key.

The actual file encryption key remains protected inside CyberShield.

Thanks,<br>
**CyberShield Security System**

</x-mail::message>
