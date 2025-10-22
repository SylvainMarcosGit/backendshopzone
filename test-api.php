<?php

/**
 * Script de test pour vérifier les routes API
 * Usage: php test-api.php
 */

$baseUrl = 'http://localhost:8080/api';

function testEndpoint($url, $method = 'GET', $data = null) {
    $ch = curl_init();
    
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json'
    ]);
    
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        if ($data) {
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
    }
    
    $response = curl_exec($ch);
    $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $error = curl_error($ch);
    
    curl_close($ch);
    
    return [
        'url' => $url,
        'method' => $method,
        'http_code' => $httpCode,
        'response' => $response,
        'error' => $error
    ];
}

echo "🧪 Test des routes API SHOPZONE\n";
echo "==============================\n\n";

// Test 1: Health check
echo "1. Test Health Check\n";
$result = testEndpoint($baseUrl . '/health');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 100) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

// Test 2: Categories
echo "2. Test Categories\n";
$result = testEndpoint($baseUrl . '/categories');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 200) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

// Test 3: Shops
echo "3. Test Shops\n";
$result = testEndpoint($baseUrl . '/shops');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 200) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

// Test 4: Products
echo "4. Test Products\n";
$result = testEndpoint($baseUrl . '/products');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 200) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

// Test 5: Featured Products
echo "5. Test Featured Products\n";
$result = testEndpoint($baseUrl . '/products/featured');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 200) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

// Test 6: CORS
echo "6. Test CORS\n";
$result = testEndpoint($baseUrl . '/test-cors');
echo "   URL: {$result['url']}\n";
echo "   Status: {$result['http_code']}\n";
echo "   Response: " . substr($result['response'], 0, 200) . "...\n";
echo "   " . ($result['http_code'] === 200 ? "✅ OK" : "❌ FAILED") . "\n\n";

echo "🎯 Tests terminés!\n";
echo "Si tous les tests sont ✅, votre API fonctionne correctement.\n";
echo "Si certains tests sont ❌, vérifiez que le serveur Laravel est démarré.\n";
