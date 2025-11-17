# API Error Handling Tests

Bu dosya API'nin hata yönetimini test etmek için kullanılır.

## Test Senaryoları

### 1. Invalid Token (401)
```bash
curl --location 'http://127.0.0.1:8000/api/auth/me' \
--header 'Authorization: Bearer invalid_token_here' \
--header 'Content-Type: application/json'
```

**Beklenen Response:**
```json
{
  "success": false,
  "message": "Unauthenticated. Please login first.",
  "error": "Token is invalid or expired"
}
```
**Status Code:** 401

---

### 2. Endpoint Not Found (404)
```bash
curl --location 'http://127.0.0.1:8000/api/nonexistent' \
--header 'Content-Type: application/json'
```

**Beklenen Response:**
```json
{
  "success": false,
  "message": "Endpoint not found",
  "error": "The requested endpoint does not exist"
}
```
**Status Code:** 404

---

### 3. Method Not Allowed (405)
```bash
curl --location --request DELETE 'http://127.0.0.1:8000/api/auth/login' \
--header 'Content-Type: application/json'
```

**Beklenen Response:**
```json
{
  "success": false,
  "message": "Method not allowed",
  "error": "The HTTP method is not supported for this endpoint"
}
```
**Status Code:** 405

---

### 4. Validation Error (422)
```bash
curl --location 'http://127.0.0.1:8000/api/auth/login' \
--header 'Content-Type: application/json' \
--data-raw '{
  "email": "invalid-email"
}'
```

**Beklenen Response:**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": ["The email must be a valid email address."],
    "password": ["The password field is required."]
  }
}
```
**Status Code:** 422

---

### 5. Missing Token (401)
```bash
curl --location 'http://127.0.0.1:8000/api/auth/me' \
--header 'Content-Type: application/json'
```

**Beklenen Response:**
```json
{
  "success": false,
  "message": "Unauthenticated",
  "error": "Token is invalid or expired"
}
```
**Status Code:** 401

---

## Tüm API Hataları JSON Formatında

Artık API'de:
- ✅ 401 - Unauthenticated (Geçersiz/eksik token)
- ✅ 404 - Not Found (Endpoint veya kaynak bulunamadı)
- ✅ 405 - Method Not Allowed (Yanlış HTTP metodu)
- ✅ 422 - Validation Error (Doğrulama hatası)
- ✅ 500 - Server Error (Sunucu hatası)
- ✅ Database Errors (Veritabanı hataları)

Tüm hatalar **JSON** olarak dönüyor! ✨

## Debug Modu

`.env` dosyasında:
- `APP_DEBUG=true` → Hata detayları gösterilir
- `APP_DEBUG=false` → Genel hata mesajları gösterilir (Production için)

## Production İçin

Production'da `.env` dosyasını şu şekilde ayarla:

```env
APP_ENV=production
APP_DEBUG=false
```

Bu durumda hassas bilgiler gösterilmez.

