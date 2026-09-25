import base64
import json
import os
import sys
import tempfile
import uuid
import tkinter as tk
from tkinter import filedialog, messagebox
from datetime import datetime

from cryptography.hazmat.primitives import hashes
from cryptography.hazmat.primitives.kdf.pbkdf2 import PBKDF2HMAC
from cryptography.hazmat.primitives.ciphers.aead import AESGCM


APP_TITLE = "CyberShield External Viewer"
EXPECTED_FORMAT = "CYBERSHIELD_EXTERNAL_OFFLINE_PACKAGE"
EXPECTED_VERSION = 2


class CyberShieldViewer(tk.Tk):
    def __init__(self):
        super().__init__()
        self.title(APP_TITLE)
        self.geometry("700x520")
        self.resizable(False, False)
        self.configure(bg="#0b1425")

        self.file_path = tk.StringVar()
        self.share_key = tk.StringVar()

        # Auto-load a .csafe file when it is double-clicked in Windows.
        if len(sys.argv) > 1:
            incoming = os.path.abspath(sys.argv[1])
            if os.path.isfile(incoming) and incoming.lower().endswith(".csafe"):
                self.file_path.set(incoming)

        tk.Label(
            self,
            text="CyberShield",
            font=("Segoe UI", 28, "bold"),
            fg="white",
            bg="#0b1425",
        ).pack(pady=(28, 4))

        tk.Label(
            self,
            text="External Protected File Viewer",
            font=("Segoe UI", 13),
            fg="#9db2d1",
            bg="#0b1425",
        ).pack(pady=(0, 24))

        body = tk.Frame(self, bg="#101b2f", padx=24, pady=22)
        body.pack(fill="both", expand=True, padx=28, pady=(0, 28))

        tk.Label(
            body,
            text="Protected .csafe File",
            font=("Segoe UI", 10, "bold"),
            fg="white",
            bg="#101b2f",
        ).pack(anchor="w")

        file_row = tk.Frame(body, bg="#101b2f")
        file_row.pack(fill="x", pady=(7, 18))

        self.file_entry = tk.Entry(
            file_row,
            textvariable=self.file_path,
            font=("Segoe UI", 10),
            state="readonly",
        )
        self.file_entry.pack(side="left", fill="x", expand=True, ipady=8)

        tk.Button(
            file_row,
            text="Choose File",
            command=self.choose_file,
            font=("Segoe UI", 10, "bold"),
            padx=14,
            pady=7,
        ).pack(side="left", padx=(10, 0))

        tk.Label(
            body,
            text="External Decryption Key",
            font=("Segoe UI", 10, "bold"),
            fg="white",
            bg="#101b2f",
        ).pack(anchor="w")

        self.key_entry = tk.Entry(
            body,
            textvariable=self.share_key,
            font=("Consolas", 11, "bold"),
            justify="center",
        )
        self.key_entry.pack(fill="x", pady=(7, 18), ipady=8)

        tk.Button(
            body,
            text="Decrypt & Open File",
            command=self.decrypt_and_open,
            font=("Segoe UI", 12, "bold"),
            bg="#2563eb",
            fg="white",
            activebackground="#3b82f6",
            activeforeground="white",
            relief="flat",
            pady=12,
        ).pack(fill="x")

        tk.Label(
            body,
            text="No CyberShield login, IP address, or same Wi-Fi is required.",
            font=("Segoe UI", 9),
            fg="#8299bb",
            bg="#101b2f",
        ).pack(pady=(14, 0))

    def choose_file(self):
        path = filedialog.askopenfilename(
            title="Select CyberShield .csafe file",
            filetypes=[("CyberShield protected files", "*.csafe"), ("All files", "*.*")],
        )
        if path:
            self.file_path.set(path)

    def decrypt_and_open(self):
        path = self.file_path.get().strip()
        key_text = self.share_key.get().strip().upper()

        if not path:
            messagebox.showerror(APP_TITLE, "Please select a .csafe file.")
            return

        if not key_text:
            messagebox.showerror(APP_TITLE, "Please enter the External Decryption Key.")
            return

        try:
            with open(path, "r", encoding="utf-8") as f:
                package = json.load(f)

            if package.get("format") != EXPECTED_FORMAT or int(package.get("version", 0)) != EXPECTED_VERSION:
                raise ValueError(
                    "This is not an offline CyberShield external package.\n"
                    "Ask the sender to generate a NEW external .csafe file."
                )

            expires_at = package.get("expires_at")
            if expires_at:
                expiry = datetime.fromisoformat(expires_at.replace("Z", "+00:00"))
                now = datetime.now(expiry.tzinfo) if expiry.tzinfo else datetime.now()
                if now > expiry:
                    raise ValueError("This external package has expired.")

            salt = base64.b64decode(package["salt"])
            iv = base64.b64decode(package["iv"])
            tag = base64.b64decode(package["tag"])
            ciphertext = base64.b64decode(package["encrypted_payload"])
            aad = base64.b64decode(package["aad"])
            iterations = int(package.get("iterations", 250000))

            kdf = PBKDF2HMAC(
                algorithm=hashes.SHA256(),
                length=32,
                salt=salt,
                iterations=iterations,
            )
            derived_key = kdf.derive(key_text.encode("utf-8"))

            plaintext = AESGCM(derived_key).decrypt(
                iv,
                ciphertext + tag,
                aad,
            )

            original_name = os.path.basename(
                package.get("original_file_name") or "CyberShield_External_File"
            )

            temp_dir = os.path.join(
                tempfile.gettempdir(),
                "CyberShieldExternal",
                str(uuid.uuid4()),
            )
            os.makedirs(temp_dir, exist_ok=True)

            output_path = os.path.join(temp_dir, original_name)

            with open(output_path, "wb") as f:
                f.write(plaintext)

            messagebox.showinfo(
                APP_TITLE,
                "Key verified successfully.\n\nThe protected file will now open.",
            )

            os.startfile(output_path)

        except Exception as e:
            messagebox.showerror(
                APP_TITLE,
                "Could not decrypt this file.\n\n"
                "Check that:\n"
                "ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢ You selected the correct NEW external .csafe file\n"
                "ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢ The External Decryption Key is correct\n"
                "ÃƒÂ¢Ã¢â€šÂ¬Ã‚Â¢ The package has not expired\n\n"
                f"Details: {e}",
            )


if __name__ == "__main__":
    app = CyberShieldViewer()
    app.mainloop()

