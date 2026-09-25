<x-mail::message>

# CyberShield External Share Key

Hello {{ $sender->name }},

You generated an external sharing key for this protected Internal file:

**File:** {{ $file->file_name }}

**External sharing expires:**  
{{ $externalShare->expires_at->format('d M Y, h:i A') }}

---

## External Share Key

<x-mail::panel>
# {{ $shareKey }}
</x-mail::panel>

## External Unlock Page

{{ $unlockUrl }}

### How to share safely

1. Send the encrypted `.csafe` file to the intended outsider through WhatsApp, email, USB, or another channel.
2. Send the **External Share Key separately**.
3. The outsider opens the External Unlock Page.
4. They upload the `.csafe` file and enter this key.
5. CyberShield validates the package and opens it only inside the **Protected Viewer**.

### Security rules

- The `.csafe` file alone cannot reveal the original document.
- This key is for an **external share**, not the employee's normal CyberShield access key.
- External sharing is available only for **Internal** files.
- **Confidential** files cannot be externally shared.
- Outsiders do not receive a normal original-file download button.
- The key stops working when this external share expires or is revoked.

Thanks,<br>
**CyberShield Security System**

</x-mail::message>
