<?php
// Enkripsi teks dengan Stream XOR lalu diubah ke Base64
function xor_encrypt($plaintext, $key) {
    if ($plaintext === '' || $key === '') {
        return '';
    }
    
    $output = '';
    $key_len = strlen($key);
    $text_len = strlen($plaintext);
    
    for ($i = 0; $i < $text_len; $i++) {
        $k = $key[$i % $key_len];
        $output .= ($plaintext[$i] ^ $k);
    }
    
    return base64_encode($output);
}

// Decode Base64 lalu dekripsi dengan XOR menggunakan kunci yang sama
function xor_decrypt($ciphertext_base64, $key) {
    if ($ciphertext_base64 === '' || $key === '') {
        return '';
    }
    
    $ciphertext = base64_decode($ciphertext_base64);
    if ($ciphertext === false) {
        return '';
    }
    
    $output = '';
    $key_len = strlen($key);
    $text_len = strlen($ciphertext);
    
    for ($i = 0; $i < $text_len; $i++) {
        $k = $key[$i % $key_len];
        $output .= ($ciphertext[$i] ^ $k);
    }
    
    return $output;
}
?>
