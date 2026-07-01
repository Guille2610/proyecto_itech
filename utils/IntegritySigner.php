<?php
class IntegritySigner
{
    private static string $privateKeyPath = __DIR__ . '/../keys/private_key.pem';
    private static string $publicKeyPath  = __DIR__ . '/../keys/public_key.pem';

    public static function ensureKeys(): void
    {
        $dir = __DIR__ . '/../keys';
        if (!is_dir($dir)) mkdir($dir, 0700, true);

        if (!file_exists(self::$privateKeyPath)) {
            $res = openssl_pkey_new([
                'private_key_bits' => 2048,
                'private_key_type' => OPENSSL_KEYTYPE_RSA,
            ]);
            openssl_pkey_export($res, $privKey);
            file_put_contents(self::$privateKeyPath, $privKey);

            $pubKeyDetails = openssl_pkey_get_details($res);
            file_put_contents(self::$publicKeyPath, $pubKeyDetails['key']);
        }
    }

    public static function buildPayload(array $data): string
    {
        return implode('|', [
            $data['nombre']   ?? '',
            $data['apellido'] ?? '',
            $data['identidad']?? '',
            $data['correo']   ?? '',
            $data['celular']  ?? '',
            $data['sexo_id'] ?? '', // <--- CORREGIDO: antes era 'sexo'
        ]);
    }

    public static function sign(array $data): array
    {
        self::ensureKeys();
        $payload = self::buildPayload($data);
        $hash = hash('sha256', $payload);

        $privateKey = openssl_pkey_get_private(file_get_contents(self::$privateKeyPath));
        openssl_sign($payload, $signature, $privateKey, OPENSSL_ALGO_SHA256);

        return [$hash, base64_encode($signature)];
    }

    public static function verify(array $data, string $storedHash, string $storedSignature): bool
    {
        self::ensureKeys();
        $payload = self::buildPayload($data);
        $currentHash = hash('sha256', $payload);

        if (!hash_equals($storedHash, $currentHash)) {
            return false;
        }

        $publicKey = openssl_pkey_get_public(file_get_contents(self::$publicKeyPath));
        $result = openssl_verify($payload, base64_decode($storedSignature), $publicKey, OPENSSL_ALGO_SHA256);

        return $result === 1;
    }
}