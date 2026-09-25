<?php

namespace App\Services;

use RuntimeException;

class EncryptionService
{
    /**
     * CyberShield file encryption standard.
     *
     * AES-256-GCM
     * - 32-byte unique key per file
     * - 12-byte nonce/IV
     * - 16-byte authentication tag
     *
     * The returned encrypted container contains:
     *
     * CSF1
     * nonce
     * authentication tag
     * encrypted content
     *
     * The unique file key is returned separately so that it
     * can later be stored securely and reused by the owner
     * or an authorized employee.
     */

    private string $cipher = 'aes-256-gcm';

    private int $keyLength = 32;

    private int $ivLength = 12;

    private int $tagLength = 16;

    /**
     * Generate a unique 256-bit key for ONE file.
     */
    public function generateKey(): string
    {
        return random_bytes($this->keyLength);
    }

    /**
     * Encrypt file content using AES-256-GCM.
     *
     * @return array{
     *     container: string,
     *     key: string,
     *     nonce: string,
     *     tag: string
     * }
     */
    public function encrypt(string $data, ?string $key = null): array
    {
        if ($key === null) {
            $key = $this->generateKey();
        }

        if (strlen($key) !== $this->keyLength) {
            throw new RuntimeException(
                'Encryption key must be exactly 32 bytes.'
            );
        }

        $nonce = random_bytes($this->ivLength);

        $tag = '';

        $encrypted = openssl_encrypt(
            $data,
            $this->cipher,
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag,
            '',
            $this->tagLength
        );

        if ($encrypted === false) {
            throw new RuntimeException(
                'AES-256-GCM encryption failed.'
            );
        }

        /*
         * CyberShield protected container format:
         *
         * CSF1
         * + nonce
         * + authentication tag
         * + encrypted content
         *
         * This is a genuine encrypted container and is not
         * simply a renamed original document.
         */

        $container =
            'CSF1' .
            $nonce .
            $tag .
            $encrypted;

        return [
            'container' => $container,
            'key' => $key,
            'nonce' => $nonce,
            'tag' => $tag,
        ];
    }

    /**
     * Decrypt a CyberShield .csafe container.
     */
    public function decrypt(
        string $container,
        string $key
    ): string {
        if (strlen($key) !== $this->keyLength) {
            throw new RuntimeException(
                'Decryption key must be exactly 32 bytes.'
            );
        }

        /*
         * Minimum:
         *
         * 4 bytes  = CSF1
         * 12 bytes = nonce
         * 16 bytes = authentication tag
         */

        $minimumLength =
            4 +
            $this->ivLength +
            $this->tagLength;

        if (strlen($container) < $minimumLength) {
            throw new RuntimeException(
                'Invalid CyberShield protected file.'
            );
        }

        $magic = substr(
            $container,
            0,
            4
        );

        if ($magic !== 'CSF1') {
            throw new RuntimeException(
                'Invalid CyberShield file format.'
            );
        }

        $offset = 4;

        $nonce = substr(
            $container,
            $offset,
            $this->ivLength
        );

        $offset += $this->ivLength;

        $tag = substr(
            $container,
            $offset,
            $this->tagLength
        );

        $offset += $this->tagLength;

        $encrypted = substr(
            $container,
            $offset
        );

        $decrypted = openssl_decrypt(
            $encrypted,
            $this->cipher,
            $key,
            OPENSSL_RAW_DATA,
            $nonce,
            $tag
        );

        if ($decrypted === false) {
            throw new RuntimeException(
                'The file could not be decrypted. The key may be invalid or the file may have been modified.'
            );
        }

        return $decrypted;
    }

    /**
     * Convert binary key to a safe Base64 representation.
     *
     * This is useful when storing the key encrypted in the database
     * or sending it through email.
     */
    public function encodeKey(string $key): string
    {
        return base64_encode($key);
    }

    /**
     * Convert Base64 key back to binary.
     */
    public function decodeKey(string $encodedKey): string
    {
        $key = base64_decode(
            $encodedKey,
            true
        );

        if ($key === false) {
            throw new RuntimeException(
                'Invalid encryption key format.'
            );
        }

        if (strlen($key) !== $this->keyLength) {
            throw new RuntimeException(
                'Invalid encryption key length.'
            );
        }

        return $key;
    }

    /**
     * Get the encryption key length.
     */
    public function getKeyLength(): int
    {
        return $this->keyLength;
    }

    /**
     * Get the nonce length.
     */
    public function getIvLength(): int
    {
        return $this->ivLength;
    }

    /**
     * Get the authentication tag length.
     */
    public function getTagLength(): int
    {
        return $this->tagLength;
    }
}