--TEST--
secp256k1_ecdh() with raw=true returns the X coordinate without hashing
--EXTENSIONS--
secp256k1
--SKIPIF--
<?php
if (!function_exists('secp256k1_ecdh')) die('skip ECDH module not available');
?>
--FILE--
<?php

$sk1 = str_repeat("\x01", 32);
$sk2 = str_repeat("\x02", 32);
$pk1 = secp256k1_ec_pubkey_create($sk1);
$pk2 = secp256k1_ec_pubkey_create($sk2);

// raw=true returns the raw X coordinate (32 bytes)
$raw = secp256k1_ecdh($pk2, $sk1, true);
var_dump(strlen($raw));
var_dump(bin2hex($raw));

// Commutativity holds in raw mode
$raw2 = secp256k1_ecdh($pk1, $sk2, true);
var_dump($raw === $raw2);

// raw output differs from default (SHA256-hashed) output
$hashed = secp256k1_ecdh($pk2, $sk1);
var_dump($raw !== $hashed);

// raw=false behaves like default
$explicit_false = secp256k1_ecdh($pk2, $sk1, false);
var_dump($explicit_false === $hashed);

?>
--EXPECT--
int(32)
string(64) "d0158a38faf6118af133af12d9bfa388eab4a08d1a2088ea6e6ec1269e03567f"
bool(true)
bool(true)
bool(true)
