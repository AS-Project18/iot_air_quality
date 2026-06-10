# 🌬️ Sistem Monitoring Kualitas Udara Indoor Berbasis IoT

![CodeIgniter](https://img.shields.io/badge/CodeIgniter-4.x-red?style=flat-square&logo=codeigniter)
![PHP](https://img.shields.io/badge/PHP-8.2+-blue?style=flat-square&logo=php)
![MariaDB](https://img.shields.io/badge/MariaDB-10.x-blue?style=flat-square&logo=mariadb)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.x-purple?style=flat-square&logo=bootstrap)
![ESP32](https://img.shields.io/badge/ESP32-IoT-green?style=flat-square&logo=espressif)

## 📋 Deskripsi Project

Aplikasi web untuk monitoring dan analisis kualitas udara di dalam ruangan (indoor) secara real-time menggunakan teknologi IoT. Sistem ini mengintegrasikan perangkat ESP32 dengan berbagai sensor untuk mengukur parameter kualitas udara, kemudian menampilkan data dalam bentuk dashboard interaktif dengan fitur analisis, prediksi, dan sistem peringatan otomatis.

## ✨ Fitur Utama

### 📊 Dashboard Real-Time

- Monitoring data kualitas udara secara real-time (update setiap 5 detik)
- Visualisasi data dengan grafik interaktif menggunakan Chart.js
- Status kualitas udara: **Baik**, **Sedang**, **Buruk**, **Berbahaya**
- Indikator visual untuk setiap parameter sensor

### 📈 Analisis Data

- Histori data dengan filter tanggal
- Grafik tren perubahan kualitas udara (harian, mingguan, bulanan)
- Statistik parameter: nilai minimum, maksimum, rata-rata
- Export data ke format CSV/PDF

### 🔔 Sistem Alert

- Notifikasi otomatis saat parameter melewati ambang batas
- Level peringatan: Info, Warning, Danger
- Histori alert dengan status (dibaca/belum dibaca)
- Konfigurasi threshold untuk setiap parameter

### 🔮 Prediksi Kualitas Udara

- Prediksi sederhana menggunakan algoritma regresi linier
- Estimasi kualitas udara untuk periode mendatang
- Visualisasi grafik prediksi vs aktual

### 📄 Laporan

- Laporan harian, mingguan, dan bulanan
- Summary statistik kualitas udara
- Export laporan ke PDF
- Grafik dan tabel komprehensif

### 🔧 Manajemen Perangkat

- Monitoring status perangkat IoT
- Informasi koneksi dan last seen
- Konfigurasi API key untuk setiap perangkat

## 🛠️ Teknologi yang Digunakan

### Backend

- **Framework**: CodeIgniter 4
- **Database**: MariaDB 10.x
- **PHP**: Version 8.2 atau lebih tinggi

### Frontend

- **UI Framework**: Bootstrap 5
- **Grafik**: Chart.js
- **Tabel Data**: DataTables
- **Alert/Modal**: SweetAlert2
- **Icon**: Font Awesome
- **AJAX**: Native Fetch API

### IoT Hardware

- **Microcontroller**: ESP32
- **Sensor PM2.5**: PMS5003
- **Sensor CO**: MQ-7
- **Sensor eCO2/TVOC**: SGP30
- **Sensor Suhu/Kelembaban**: DHT22

### Komunikasi

- **Protocol**: HTTP POST JSON
- **Authentication**: API Key
- **Real-time Update**: AJAX Polling (5 detik)

## 📦 Requirements

### Server Requirements

- PHP >= 8.2
- Composer
- MariaDB/MySQL >= 10.x
- Web Server (Apache/Nginx)

### PHP Extensions

- intl
- mbstring
- mysqli
- json
- curl

### Recommended Tools

- Laragon/XAMPP/MAMP (untuk development)
- Git
- Postman (untuk testing API)

## 🚀 Instalasi

### 1. Clone Repository

```bash
git clone https://github.com/AS-Project18/iot_air_quality.git
cd iot_air_quality
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Setup Environment

Copy file `env` menjadi `.env`:

```bash
copy env .env
```

Edit file `.env` dan sesuaikan konfigurasi:

```env
#--------------------------------------------------------------------
# ENVIRONMENT
#--------------------------------------------------------------------
CI_ENVIRONMENT = development

#--------------------------------------------------------------------
# APP
#--------------------------------------------------------------------
app.baseURL = 'http://localhost:8080/'
app.indexPage = ''

#--------------------------------------------------------------------
# DATABASE
#--------------------------------------------------------------------
database.default.hostname = localhost
database.default.database = db_air_quality
database.default.username = root
database.default.password = 
database.default.DBDriver = MySQLi
database.default.DBPrefix =
database.default.port = 3306

#--------------------------------------------------------------------
# SECURITY
#--------------------------------------------------------------------
encryption.key = your-encryption-key-here
```

### 4. Generate Encryption Key

Jalankan command berikut untuk generate encryption key:

```bash
php spark key:generate
```

### 5. Setup Database

Buat database baru di MariaDB/MySQL:

```sql
CREATE DATABASE db_air_quality CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

Jalankan migration untuk membuat tabel:

```bash
php spark migrate
```

Jalankan seeder untuk data awal (optional):

```bash
php spark db:seed DatabaseSeeder
```

### 6. Setup Web Server

#### Menggunakan PHP Built-in Server (Development)

```bash
php spark serve
```

Aplikasi dapat diakses di: `http://localhost:8080`

#### Menggunakan Apache/Nginx (Production)

Arahkan document root ke folder `public/` dan pastikan mod_rewrite aktif.

**Apache Virtual Host Example:**

```apache
<VirtualHost *:80>
    ServerName air-quality.local
    DocumentRoot "C:/laragon/www/ta-mku/public"
    
    <Directory "C:/laragon/www/ta-mku/public">
        AllowOverride All
        Require all granted
    </Directory>
</VirtualHost>
```

### 7. Setup Akun Admin

Setelah instalasi, login dengan kredensial default:

```
Username: admin@example.com
Password: admin123
```

⚠️ **PENTING**: Segera ubah password default setelah login pertama kali!

### 8. Setup API Key untuk Perangkat IoT

1. Login ke dashboard
2. Navigasi ke menu **Devices**
3. Tambah perangkat baru dan salin API Key
4. Masukkan API Key ke kode ESP32

### 9. Konfigurasi ESP32 (Perangkat IoT)

#### Library yang Dibutuhkan

Install library berikut melalui Arduino IDE Library Manager:

- **WiFi.h** - Built-in ESP32
- **HTTPClient.h** - Built-in ESP32
- **ArduinoJson** - by Benoit Blanchon (versi 6.x)
- **Adafruit_Sensor** - by Adafruit
- **DHT sensor library** - by Adafruit
- **Adafruit_SGP30** - by Adafruit
- **PMS Library** - by Fu Zhicheng

#### Konfigurasi WiFi dan API

Buat file konfigurasi di ESP32:

```cpp
// WiFi Configuration
const char* WIFI_SSID = "Nama_WiFi_Anda";
const char* WIFI_PASSWORD = "Password_WiFi_Anda";

// API Configuration
const char* API_URL = "http://192.168.1.100:8080/api/iot/readings";
const char* API_KEY = "your-device-api-key-from-dashboard";
const char* DEVICE_CODE = "ESP32-001";

// Sensor Reading Interval (milliseconds)
const unsigned long READING_INTERVAL = 5000; // 5 detik
```

#### Contoh Kode ESP32 Lengkap

```cpp
#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <DHT.h>
#include "PMS.h"
#include <Adafruit_SGP30.h>

// WiFi & API Configuration
const char* WIFI_SSID = "Your_WiFi_SSID";
const char* WIFI_PASSWORD = "Your_WiFi_Password";
const char* API_URL = "http://192.168.1.100:8080/api/iot/readings";
const char* API_KEY = "your-api-key-here";
const char* DEVICE_CODE = "ESP32-001";

// Sensor Pins
#define DHTPIN 4
#define DHTTYPE DHT22
#define MQ7_PIN 34
#define PMS_RX_PIN 16
#define PMS_TX_PIN 17

// Initialize Sensors
DHT dht(DHTPIN, DHTTYPE);
PMS pms(Serial2);
PMS::DATA pmsData;
Adafruit_SGP30 sgp;

// Timing
unsigned long lastReading = 0;
const unsigned long READING_INTERVAL = 5000;

void setup() {
  Serial.begin(115200);
  Serial2.begin(9600, SERIAL_8N1, PMS_RX_PIN, PMS_TX_PIN);
  
  // Initialize WiFi
  connectWiFi();
  
  // Initialize Sensors
  dht.begin();
  pms.passiveMode();
  
  if (!sgp.begin()) {
    Serial.println("SGP30 sensor tidak ditemukan!");
    while (1);
  }
  
  Serial.println("Sistem siap!");
}

void loop() {
  // Cek koneksi WiFi
  if (WiFi.status() != WL_CONNECTED) {
    connectWiFi();
  }
  
  // Baca dan kirim data setiap interval
  if (millis() - lastReading >= READING_INTERVAL) {
    readAndSendSensorData();
    lastReading = millis();
  }
}

void connectWiFi() {
  Serial.print("Menghubungkan ke WiFi");
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);
  
  int attempts = 0;
  while (WiFi.status() != WL_CONNECTED && attempts < 20) {
    delay(500);
    Serial.print(".");
    attempts++;
  }
  
  if (WiFi.status() == WL_CONNECTED) {
    Serial.println("\nWiFi terhubung!");
    Serial.print("IP Address: ");
    Serial.println(WiFi.localIP());
  } else {
    Serial.println("\nGagal terhubung ke WiFi!");
  }
}

void readAndSendSensorData() {
  // Baca sensor DHT22 (Suhu & Kelembaban)
  float temperature = dht.readTemperature();
  float humidity = dht.readHumidity();
  
  // Baca sensor PMS5003 (PM2.5)
  pms.requestRead();
  float pm25 = 0.0;
  if (pms.readUntil(pmsData)) {
    pm25 = pmsData.PM_AE_UG_2_5;
  }
  
  // Baca sensor MQ-7 (CO)
  int mq7Raw = analogRead(MQ7_PIN);
  float co = map(mq7Raw, 0, 4095, 0, 100) / 10.0; // Konversi ke ppm
  
  // Baca sensor SGP30 (eCO2 & TVOC)
  if (!sgp.IAQmeasure()) {
    Serial.println("Gagal membaca SGP30");
    return;
  }
  float eco2 = sgp.eCO2;
  float tvoc = sgp.TVOC;
  
  // Validasi data
  if (isnan(temperature) || isnan(humidity)) {
    Serial.println("Gagal membaca DHT22!");
    return;
  }
  
  // Tampilkan data di Serial Monitor
  Serial.println("\n===== Data Sensor =====");
  Serial.printf("PM2.5: %.1f µg/m³\n", pm25);
  Serial.printf("CO: %.1f ppm\n", co);
  Serial.printf("eCO2: %.0f ppm\n", eco2);
  Serial.printf("TVOC: %.0f ppb\n", tvoc);
  Serial.printf("Temperature: %.1f °C\n", temperature);
  Serial.printf("Humidity: %.1f %%\n", humidity);
  Serial.println("======================");
  
  // Kirim data ke server
  sendToServer(pm25, co, eco2, tvoc, temperature, humidity);
}

void sendToServer(float pm25, float co, float eco2, float tvoc, 
                  float temperature, float humidity) {
  
  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("WiFi tidak terhubung!");
    return;
  }
  
  HTTPClient http;
  http.begin(API_URL);
  http.addHeader("Content-Type", "application/json");
  http.addHeader("X-API-Key", API_KEY);
  
  // Buat JSON payload
  StaticJsonDocument<256> doc;
  doc["device_code"] = DEVICE_CODE;
  doc["pm25"] = round(pm25 * 10) / 10.0;
  doc["co"] = round(co * 10) / 10.0;
  doc["eco2"] = (int)eco2;
  doc["tvoc"] = (int)tvoc;
  doc["temperature"] = round(temperature * 10) / 10.0;
  doc["humidity"] = round(humidity * 10) / 10.0;
  
  String jsonString;
  serializeJson(doc, jsonString);
  
  Serial.println("\nMengirim data ke server...");
  Serial.println(jsonString);
  
  // Kirim HTTP POST request
  int httpResponseCode = http.POST(jsonString);
  
  // Handle response
  if (httpResponseCode > 0) {
    String response = http.getString();
    Serial.printf("HTTP Response code: %d\n", httpResponseCode);
    Serial.println("Response: " + response);
    
    if (httpResponseCode == 201) {
      Serial.println("✓ Data berhasil dikirim!");
    } else {
      Serial.println("✗ Data gagal disimpan di server");
    }
  } else {
    Serial.printf("✗ Error mengirim data: %s\n", 
                  http.errorToString(httpResponseCode).c_str());
  }
  
  http.end();
}
```

#### Troubleshooting ESP32

**Problem: WiFi tidak terhubung**

- Pastikan SSID dan password benar
- Cek jarak ESP32 dengan router
- Pastikan WiFi 2.4GHz (ESP32 tidak support 5GHz)

**Problem: HTTP Error 401 (Unauthorized)**

- Cek API Key sudah benar
- Pastikan device sudah terdaftar di dashboard
- Cek header `X-API-Key` sudah dikirim

**Problem: HTTP Error 400 (Bad Request)**

- Cek format JSON sudah benar
- Pastikan semua field required terisi
- Cek tipe data (pm25 harus float, eco2 harus int, dll)

**Problem: Sensor tidak terbaca**

- Cek koneksi kabel sensor
- Pastikan library sensor sudah terinstall
- Cek pin yang digunakan sudah benar
- Test sensor satu per satu

**Problem: Data tidak muncul di dashboard**

- Cek response code dari server (harus 201)
- Buka Serial Monitor untuk lihat error
- Pastikan device_code sesuai dengan yang di dashboard
- Cek koneksi internet server

#### Monitoring ESP32

Gunakan Serial Monitor (115200 baud) untuk melihat:

- Status koneksi WiFi
- Data sensor yang terbaca
- Response dari server
- Error messages

#### Tips Optimasi

1. **Power Management**: Gunakan deep sleep jika interval pengiriman > 30 detik
2. **Error Handling**: Tambahkan retry mechanism jika gagal kirim data
3. **Data Buffering**: Simpan data ke SPIFFS jika offline, kirim saat online
4. **Watchdog Timer**: Gunakan WDT untuk auto-restart jika ESP32 hang
5. **OTA Update**: Implementasi OTA untuk update firmware secara remote

## 📁 Struktur Project

```
ta-mku/
├── app/
│   ├── Controllers/          # HTTP Controllers
│   │   ├── Auth.php         # Authentication
│   │   ├── Dashboard.php    # Dashboard utama
│   │   ├── Reading.php      # Data pembacaan sensor
│   │   ├── Device.php       # Manajemen perangkat
│   │   ├── Alert.php        # Sistem alert
│   │   ├── Prediction.php   # Prediksi
│   │   ├── Report.php       # Laporan
│   │   └── Api/            # API Controllers
│   │       ├── IoTController.php
│   │       └── ...
│   │
│   ├── Models/              # Database Models
│   │   ├── UserModel.php
│   │   ├── DeviceModel.php
│   │   ├── SensorReadingModel.php
│   │   ├── ThresholdModel.php
│   │   ├── AlertModel.php
│   │   └── PredictionModel.php
│   │
│   ├── Libraries/           # Business Logic
│   │   ├── AirQualityService.php
│   │   ├── AlertService.php
│   │   └── PredictionService.php
│   │
│   ├── Filters/             # HTTP Filters
│   │   ├── AuthFilter.php
│   │   └── ApiKeyFilter.php
│   │
│   ├── Views/               # HTML Templates
│   │   ├── layouts/
│   │   ├── dashboard/
│   │   ├── readings/
│   │   ├── devices/
│   │   ├── alerts/
│   │   ├── predictions/
│   │   └── reports/
│   │
│   └── Database/
│       ├── Migrations/      # Database migrations
│       └── Seeds/           # Database seeders
│
├── public/                  # Public files (Document Root)
│   ├── index.php
│   ├── css/
│   ├── js/
│   └── assets/
│
└── writable/               # Writable directory
    ├── logs/
    ├── cache/
    └── uploads/
```

## 🔌 API Documentation

### Base URL

```
http://localhost:8080/api
```

### Authentication

Endpoint untuk IoT (POST sensor data) memerlukan API Key di header:

```
X-API-Key: your-device-api-key
```

Endpoint lainnya untuk dashboard dapat diakses tanpa API key.

### Endpoints

#### 1. Post Sensor Data (dari ESP32)

**POST** `/api/iot/readings`

**Headers:**

```
Content-Type: application/json
X-API-Key: your-device-api-key
```

**Request Body:**

```json
{
  "device_code": "ESP32-001",
  "pm25": 35.5,
  "co": 2.3,
  "eco2": 450,
  "tvoc": 120,
  "temperature": 26.5,
  "humidity": 65.2
}
```

**Response Success (201):**

```json
{
  "status": true,
  "message": "Data sensor berhasil disimpan",
  "data": {
    "id": 123,
    "device_id": 1,
    "pm25": 35.5,
    "co": 2.3,
    "eco2": 450,
    "tvoc": 120,
    "temperature": 26.5,
    "humidity": 65.2,
    "air_quality_status": "Sedang",
    "air_quality_score": 65.5,
    "recommendation": "Pertimbangkan untuk membuka jendela",
    "dominant_parameter": "pm25",
    "created_at": "2026-06-10 14:30:00"
  },
  "air_quality": {
    "status": "Sedang",
    "score": 65.5,
    "recommendation": "Pertimbangkan untuk membuka jendela",
    "dominant_parameter": "pm25"
  },
  "alerts_count": 0
}
```

**Response Error (400):**

```json
{
  "status": false,
  "message": "Validasi gagal",
  "data": {
    "errors": {
      "pm25": "Field pm25 harus diisi"
    }
  }
}
```

#### 2. Get Latest Reading

**GET** `/api/readings/latest`

**Response:**

```json
{
  "status": true,
  "message": "Data sensor terbaru berhasil diambil",
  "data": {
    "device_code": "ESP32-001",
    "device_name": "Sensor Ruang Lab",
    "room_name": "Laboratorium Komputer",
    "pm25": 35.5,
    "co": 2.3,
    "eco2": 450,
    "tvoc": 120,
    "temperature": 26.5,
    "humidity": 65.2,
    "air_quality_status": "Sedang",
    "air_quality_score": 65.5,
    "recommendation": "Pertimbangkan untuk membuka jendela",
    "dominant_parameter": "pm25",
    "created_at": "2026-06-10 14:30:00"
  }
}
```

#### 3. Get Recent Readings (10 data terbaru)

**GET** `/api/readings/recent`

**Response:**

```json
{
  "status": true,
  "message": "10 data sensor terbaru berhasil diambil",
  "data": [
    {
      "device_code": "ESP32-001",
      "device_name": "Sensor Ruang Lab",
      "room_name": "Laboratorium Komputer",
      "pm25": 35.5,
      "co": 2.3,
      "eco2": 450,
      "tvoc": 120,
      "temperature": 26.5,
      "humidity": 65.2,
      "air_quality_status": "Sedang",
      "air_quality_score": 65.5,
      "created_at": "2026-06-10 14:30:00"
    }
  ]
}
```

#### 4. Get Readings History

**GET** `/api/readings/history?device_id=1&start_date=2026-06-01&end_date=2026-06-10`

**Query Parameters:**

- `device_id` (optional): ID device untuk filter
- `start_date` (optional): Tanggal mulai (format: YYYY-MM-DD)
- `end_date` (optional): Tanggal akhir (format: YYYY-MM-DD)

**Response:**

```json
{
  "status": true,
  "message": "Riwayat data sensor berhasil diambil",
  "data": [
    {
      "device_code": "ESP32-001",
      "device_name": "Sensor Ruang Lab",
      "room_name": "Laboratorium Komputer",
      "pm25": 35.5,
      "co": 2.3,
      "eco2": 450,
      "tvoc": 120,
      "temperature": 26.5,
      "humidity": 65.2,
      "air_quality_status": "Sedang",
      "air_quality_score": 65.5,
      "created_at": "2026-06-10 14:30:00"
    }
  ]
}
```

#### 5. Get Alerts

**GET** `/api/alerts?device_id=1&level=buruk&unread=1&start_date=2026-06-01&end_date=2026-06-10`

**Query Parameters:**

- `device_id` (optional): ID device untuk filter
- `level` (optional): Level alert (sedang, buruk, berbahaya)
- `unread` (optional): Filter alert belum dibaca (1 = belum dibaca)
- `start_date` (optional): Tanggal mulai (format: YYYY-MM-DD)
- `end_date` (optional): Tanggal akhir (format: YYYY-MM-DD)

**Response:**

```json
{
  "status": true,
  "message": "Data alert berhasil diambil",
  "data": [
    {
      "id": 15,
      "device_code": "ESP32-001",
      "device_name": "Sensor Ruang Lab",
      "room_name": "Laboratorium Komputer",
      "parameter": "pm25",
      "value": 55.5,
      "threshold_value": 35.4,
      "level": "buruk",
      "message": "Kadar PM2.5 melebihi batas aman",
      "recommendation": "Gunakan air purifier atau buka jendela",
      "is_read": 0,
      "created_at": "2026-06-10 14:30:00"
    }
  ]
}
```

#### 6. Mark Alert as Read

**POST** `/api/alerts/mark-read/15`

**Response:**

```json
{
  "status": true,
  "message": "Alert berhasil ditandai sebagai sudah dibaca"
}
```

#### 7. Mark All Alerts as Read

**POST** `/api/alerts/mark-all-read`

**Response:**

```json
{
  "status": true,
  "message": "Semua alert berhasil ditandai sebagai sudah dibaca"
}
```

#### 8. Get Latest Prediction

**GET** `/api/predictions/latest?device_id=1`

**Query Parameters:**

- `device_id` (optional): ID device untuk filter

**Response:**

```json
{
  "status": true,
  "message": "Data prediksi terbaru berhasil diambil",
  "data": {
    "id": 5,
    "device_id": 1,
    "device_code": "ESP32-001",
    "device_name": "Sensor Ruang Lab",
    "room_name": "Laboratorium Komputer",
    "predicted_pm25": 38.2,
    "predicted_co": 2.5,
    "predicted_eco2": 480,
    "predicted_tvoc": 130,
    "predicted_temperature": 27.0,
    "predicted_humidity": 66.0,
    "predicted_status": "Sedang",
    "prediction_minutes": 30,
    "confidence_score": 85.5,
    "trend_direction": "naik",
    "created_at": "2026-06-10 14:00:00"
  }
}
```

#### 9. Generate Prediction

**POST** `/api/predictions/generate`

**Request Body:**

```json
{
  "device_id": 1,
  "prediction_minutes": 30
}
```

**Response:**

```json
{
  "status": true,
  "message": "Prediksi berhasil dibuat",
  "data": {
    "id": 6,
    "device_id": 1,
    "predicted_pm25": 38.2,
    "predicted_co": 2.5,
    "predicted_eco2": 480,
    "predicted_tvoc": 130,
    "predicted_temperature": 27.0,
    "predicted_humidity": 66.0,
    "predicted_status": "Sedang",
    "prediction_minutes": 30,
    "confidence_score": 85.5,
    "trend_direction": "naik",
    "created_at": "2026-06-10 14:30:00"
  }
}
```

#### 10. Get Devices Status

**GET** `/api/devices/status`

**Response:**

```json
{
  "status": true,
  "message": "Status perangkat berhasil diambil",
  "data": [
    {
      "id": 1,
      "device_code": "ESP32-001",
      "device_name": "Sensor Ruang Lab",
      "room_name": "Laboratorium Komputer",
      "status": "online",
      "last_seen": "2026-06-10 14:30:00",
      "connection_status": "online"
    }
  ]
}
```

## 💻 Cara Penggunaan

### 1. Login ke Dashboard

Akses aplikasi melalui browser dan login menggunakan akun admin.

### 2. Setup Perangkat IoT

- Navigasi ke menu **Devices**
- Klik **Add New Device**
- Isi informasi perangkat
- Salin API Key yang dihasilkan
- Konfigurasi ESP32 dengan API Key tersebut

### 3. Monitoring Real-Time

- Dashboard akan otomatis update setiap 5 detik
- Lihat status kualitas udara pada widget utama
- Grafik real-time menampilkan perubahan setiap parameter

### 4. Lihat Histori Data

- Navigasi ke menu **Readings**
- Pilih rentang tanggal yang diinginkan
- Data akan ditampilkan dalam tabel dan grafik

### 5. Kelola Alert

- Navigasi ke menu **Alerts**
- Set threshold untuk setiap parameter
- Alert akan otomatis muncul saat nilai melewati batas

### 6. Generate Laporan

- Navigasi ke menu **Reports**
- Pilih jenis laporan (harian/mingguan/bulanan)
- Download laporan dalam format PDF

## 📷 Screenshot

> *Screenshot akan ditambahkan setelah deployment*

- Dashboard Utama
- Halaman Histori Data
- Sistem Alert
- Halaman Prediksi
- Laporan PDF

## 🔧 Konfigurasi Lanjutan

### Threshold Alert

Edit nilai threshold di file konfigurasi atau melalui dashboard:

```php
// Default threshold values
$thresholds = [
    'pm25' => 35.4,    // μg/m³
    'co' => 9.0,       // ppm
    'eco2' => 1000,    // ppm
    'tvoc' => 500,     // ppb
    'temperature' => 30, // °C
    'humidity' => 70    // %
];
```

### Interval Update Real-Time

Edit di file JavaScript dashboard (`public/js/dashboard.js`):

```javascript
// Update interval in milliseconds (default: 5000 = 5 detik)
const UPDATE_INTERVAL = 5000;
```

## 🧪 Testing

### Running Unit Tests

```bash
vendor/bin/phpunit
```

### Testing API dengan Postman

Import collection Postman yang tersedia di folder `docs/postman/`

## 🤝 Kontribusi

Project ini adalah tugas akhir, namun saran dan feedback sangat diterima.

## 📝 Lisensi

Project ini menggunakan lisensi MIT. Lihat file [LICENSE](LICENSE) untuk detail.

## 👨‍💻 Author

**[Alfin Septian]**

## 🙏 Acknowledgments

- CodeIgniter 4 Framework
- Bootstrap untuk UI components
- Chart.js untuk visualisasi data
- Komunitas open source

---

## 📞 Support & Contact

Jika ada pertanyaan atau issue, silakan:

- Open issue di GitHub
- Email: [alfin18septian@gmail.com]

---

**⭐ Jangan lupa star repository ini jika bermanfaat!**
