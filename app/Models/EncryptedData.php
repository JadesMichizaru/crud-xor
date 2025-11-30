<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class EncryptedData extends Model
{
    protected $table = 'encrypted_data';
    
    protected $fillable = [
        'encrypted_name',
        'encrypted_email', 
        'encrypted_phone',
        'encrypted_address'
    ];

    /**
     * Stream XOR Encryption/Decryption
     */
    public static function streamXor(string $data, string $key): string
    {
        $keyLength = strlen($key);
        $result = '';
        
        for ($i = 0; $i < strlen($data); $i++) {
            $result .= $data[$i] ^ $key[$i % $keyLength];
        }
        
        return $result;
    }

    /**
     * Encrypt data
     */
    public static function encrypt(string $data, string $key): string
    {
        $encrypted = self::streamXor($data, $key);
        return base64_encode($encrypted);
    }

    /**
     * Decrypt data
     */
    public static function decrypt(string $encryptedData, string $key): string
    {
        $decoded = base64_decode($encryptedData);
        return self::streamXor($decoded, $key);
    }

    /**
     * Modern Attribute Casting - Laravel 12 Style
     */
    protected function name(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->decryptAttribute('encrypted_name'),
            set: fn ($value) => [
                'encrypted_name' => self::encrypt($value, $this->getEncryptionKey())
            ]
        );
    }

    protected function email(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->decryptAttribute('encrypted_email'),
            set: fn ($value) => [
                'encrypted_email' => self::encrypt($value, $this->getEncryptionKey())
            ]
        );
    }

    protected function phone(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->decryptAttribute('encrypted_phone'),
            set: fn ($value) => [
                'encrypted_phone' => self::encrypt($value, $this->getEncryptionKey())
            ]
        );
    }

    protected function address(): Attribute
    {
        return Attribute::make(
            get: fn () => $this->decryptAttribute('encrypted_address'),
            set: fn ($value) => [
                'encrypted_address' => $value ? self::encrypt($value, $this->getEncryptionKey()) : null
            ]
        );
    }

    /**
     * Helper methods
     */
    private function decryptAttribute(string $attribute): string
    {
        if (empty($this->$attribute)) {
            return '';
        }
        
        return self::decrypt($this->$attribute, $this->getEncryptionKey());
    }

    private function getEncryptionKey(): string
    {
        return config('app.encryption_key', 'default-secret-key');
    }

    /**
     * Create new record with automatic encryption
     */
    public static function createEncrypted(array $data): self
    {
        $key = config('app.encryption_key', 'default-secret-key');
        
        return self::create([
            'encrypted_name' => self::encrypt($data['name'] ?? '', $key),
            'encrypted_email' => self::encrypt($data['email'] ?? '', $key),
            'encrypted_phone' => self::encrypt($data['phone'] ?? '', $key),
            'encrypted_address' => isset($data['address']) ? self::encrypt($data['address'], $key) : null,
        ]);
    }
}