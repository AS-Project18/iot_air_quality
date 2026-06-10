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

Semua endpoint API memerlukan API Key di header:

```
X-API-Key: your-api-key-here
```

### Endpoints

#### 1. Post Sensor Data (dari ESP32)

**POST** `/api/iot/data`

**Headers:**

```
Content-Type: application/json
X-API-Key: your-device-api-key
```

**Request Body:**

```json
{
  "device_id": "ESP32-001",
  "pm25": 35.5,
  "co": 2.3,
  "eco2": 450,
  "tvoc": 120,
  "temperature": 26.5,
  "humidity": 65.2
}
```

**Response Success (200):**

```json
{
  "status": "success",
  "message": "Data received successfully",
  "data": {
    "reading_id": 123,
    "air_quality_status": "Sedang",
    "alert_created": false
  }
}
```

#### 2. Get Latest Readings

**GET** `/api/readings/latest`

**Response:**

```json
{
  "status": "success",
  "data": {
    "reading_id": 123,
    "device_id": "ESP32-001",
    "pm25": 35.5,
    "co": 2.3,
    "eco2": 450,
    "tvoc": 120,
    "temperature": 26.5,
    "humidity": 65.2,
    "air_quality_status": "Sedang",
    "created_at": "2026-06-10 14:30:00"
  }
}
```

#### 3. Get Readings History

**GET** `/api/readings?start_date=2026-06-01&end_date=2026-06-10&limit=100`

#### 4. Get Active Alerts

**GET** `/api/alerts/active`

#### 5. Get Device Status

**GET** `/api/devices/{device_id}/status`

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
