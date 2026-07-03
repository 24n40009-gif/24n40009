<?php

function base64UrlEncode(string $data): string
{
    return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
}

function base64UrlDecode(string $data): string
{
    $padded = strtr($data, '-_', '+/');
    $pad = (4 - strlen($padded) % 4) % 4;
    return base64_decode($padded . str_repeat('=', $pad));
}

function generateChallenge(): string
{
    return random_bytes(32);
}

function expectedOrigin(): string
{
    $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
        || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
    $scheme = $https ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return $scheme . '://' . $host;
}

function expectedRpId(): string
{
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    return explode(':', $host)[0];
}

function cborDecode(string $data): mixed
{
    $offset = 0;
    return cborItem($data, $offset);
}

function cborItem(string $data, int &$offset): mixed
{
    if ($offset >= strlen($data)) {
        throw new RuntimeException('CBOR: unexpected end of data');
    }

    $byte = ord($data[$offset++]);
    $major = $byte >> 5;
    $ai = $byte & 0x1f;

    if ($ai < 24) {
        $val = $ai;
    } elseif ($ai === 24) {
        $val = ord($data[$offset++]);
    } elseif ($ai === 25) {
        $val = unpack('n', substr($data, $offset, 2))[1];
        $offset += 2;
    } elseif ($ai === 26) {
        $val = unpack('N', substr($data, $offset, 4))[1];
        $offset += 4;
    } elseif ($ai === 27) {
        $val = unpack('J', substr($data, $offset, 8))[1];
        $offset += 8;
    } else {
        throw new RuntimeException("CBOR: invalid additional info $ai");
    }

    switch ($major) {
        case 0:
            return $val;
        case 1:
            return -1 - $val;
        case 2:
            $str = substr($data, $offset, $val);
            $offset += $val;
            return $str;
        case 3:
            $str = substr($data, $offset, $val);
            $offset += $val;
            return $str;
        case 4:
            $arr = [];
            for ($i = 0; $i < $val; $i++) {
                $arr[] = cborItem($data, $offset);
            }
            return $arr;
        case 5:
            $map = [];
            for ($i = 0; $i < $val; $i++) {
                $key = cborItem($data, $offset);
                $map[$key] = cborItem($data, $offset);
            }
            return $map;
        case 6:
            return cborItem($data, $offset);
        case 7:
            if ($ai === 20) return false;
            if ($ai === 21) return true;
            if ($ai === 22) return null;
            if ($ai === 23) return null;
            return $val;
        default:
            throw new RuntimeException("CBOR: invalid major type $major");
    }
}

function derLen(int $len): string
{
    if ($len < 0x80) {
        return chr($len);
    }
    $bytes = [];
    while ($len > 0) {
        array_unshift($bytes, chr($len & 0xFF));
        $len >>= 8;
    }
    return chr(0x80 | count($bytes)) . implode('', $bytes);
}

function derIntEncode(string $int): string
{
    $int = ltrim($int, "\x00");
    if ($int === '') {
        $int = "\x00";
    }
    if ((ord($int[0]) & 0x80) !== 0) {
        $int = "\x00" . $int;
    }
    return "\x02" . derLen(strlen($int)) . $int;
}

function pemWrap(string $der): string
{
    $b64 = base64_encode($der);
    $lines = str_split($b64, 64);
    return "-----BEGIN PUBLIC KEY-----\n" . implode("\n", $lines) . "\n-----END PUBLIC KEY-----\n";
}

function derToPem(string $der): string
{
    return pemWrap($der);
}

function coseToPem(string $binary): string
{
    if (strlen($binary) > 0 && (ord($binary[0]) & 0xE0) === 0x60) {
        return derToPem($binary);
    }

    if (strlen($binary) > 0 && ord($binary[0]) === 0x30) {
        return derToPem($binary);
    }

    $key = cborDecode($binary);
    $kty = $key[1] ?? null;

    if ($kty === 2) {
        $crv = $key[-1];
        $x = $key[-2];
        $y = $key[-3];

        if ($crv === 1) {
            $prefix = hex2bin('3059301306072a8648ce3d020106082a8648ce3d03010703420004');
            return pemWrap($prefix . $x . $y);
        } elseif ($crv === 2) {
            $ecOid = "\x06\x07\x2a\x86\x48\xce\x3d\x02\x01";
            $p384Oid = "\x06\x08\x2a\x86\x48\xce\x3d\x03\x02\x06";
            $innerSeq = "\x30" . derLen(strlen($ecOid) + strlen($p384Oid)) . $ecOid . $p384Oid;
            $point = "\x04" . $x . $y;
            $bitString = "\x03" . derLen(1 + strlen($point)) . "\x00" . $point;
            $der = "\x30" . derLen(strlen($innerSeq) + strlen($bitString)) . $innerSeq . $bitString;
            return pemWrap($der);
        }
        throw new RuntimeException("Unsupported EC curve: $crv");
    }

    if ($kty === 3) {
        $n = $key[-1];
        $e = $key[-2];

        $nDer = "\x02" . derLen(strlen($n)) . derIntEncode($n);
        $nDer = "\x02" . derLen(strlen(derIntEncode($n))) . derIntEncode($n);
        $eDer = "\x02" . derLen(strlen(derIntEncode($e))) . derIntEncode($e);
        $rsaKey = "\x30" . derLen(strlen($nDer) + strlen($eDer)) . $nDer . $eDer;

        $rsaOid = "\x06\x09\x2a\x86\x48\x86\xf7\x0d\x01\x01\x01";
        $null = "\x05\x00";
        $algId = "\x30" . derLen(strlen($rsaOid) + strlen($null)) . $rsaOid . $null;

        $bitString = "\x03" . derLen(1 + strlen($rsaKey)) . "\x00" . $rsaKey;
        $der = "\x30" . derLen(strlen($algId) + strlen($bitString)) . $algId . $bitString;
        return pemWrap($der);
    }

    throw new RuntimeException("Unsupported COSE key type: $kty");
}

function rawEcdsaToDer(string $signature): string
{
    $half = intdiv(strlen($signature), 2);
    $r = derIntEncode(substr($signature, 0, $half));
    $s = derIntEncode(substr($signature, $half));
    $seq = $r . $s;
    return "\x30" . derLen(strlen($seq)) . $seq;
}

function verifyAssertion(
    string $clientDataJSON,
    string $authData,
    string $signature,
    string $pemPublicKey,
    int $alg,
    string $expectedChallenge,
    string $expectedOrigin,
    string $expectedRpId
): bool {
    $clientData = json_decode($clientDataJSON, true);
    if (!$clientData) {
        return false;
    }

    if (($clientData['type'] ?? '') !== 'webauthn.get') {
        return false;
    }

    $clientChallenge = base64UrlDecode($clientData['challenge'] ?? '');
    if (!hash_equals($expectedChallenge, $clientChallenge)) {
        return false;
    }

    if (($clientData['origin'] ?? '') !== $expectedOrigin) {
        return false;
    }

    if (strlen($authData) < 37) {
        return false;
    }

    $rpIdHash = substr($authData, 0, 32);
    $flags = ord($authData[32]);
    $expectedRpIdHash = hash('sha256', $expectedRpId, true);
    if (!hash_equals($expectedRpIdHash, $rpIdHash)) {
        return false;
    }

    if (!($flags & 0x01)) {
        return false;
    }

    $clientDataHash = hash('sha256', $clientDataJSON, true);
    $signedData = $authData . $clientDataHash;

    if ($alg === -7) {
        if (strlen($signature) > 2 && ord($signature[0]) === 0x30) {
            return openssl_verify($signedData, $signature, $pemPublicKey, OPENSSL_ALGO_SHA256) === 1;
        }
        $derSig = rawEcdsaToDer($signature);
        return openssl_verify($signedData, $derSig, $pemPublicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    if ($alg === -35) {
        if (strlen($signature) > 2 && ord($signature[0]) === 0x30) {
            return openssl_verify($signedData, $signature, $pemPublicKey, OPENSSL_ALGO_SHA384) === 1;
        }
        $derSig = rawEcdsaToDer($signature);
        return openssl_verify($signedData, $derSig, $pemPublicKey, OPENSSL_ALGO_SHA384) === 1;
    }

    if ($alg === -257) {
        return openssl_verify($signedData, $signature, $pemPublicKey, OPENSSL_ALGO_SHA256) === 1;
    }

    return false;
}
