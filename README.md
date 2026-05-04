# ProfilingSiswa API

A student profiling system built with Laravel 13, designed to track portfolios and certifications. This repository contains the backend API.

The frontend of this project is available as open-source at: [https://github.com/SatuSattr/StudentProfiling](https://github.com/SatuSattr/StudentProfiling)

## API Endpoints & Testing

All endpoints are prefixed with `/api`. Replace `http://localhost:8000` with your actual application URL.

### 1. Authentication

#### Register
```bash
curl -X POST http://localhost:8000/api/register \
     -H "Content-Type: application/json" \
     -d '{
           "name": "John Doe",
           "email": "john@example.com",
           "password": "password123",
           "password_confirmation": "password123"
         }'
```

#### Login
```bash
curl -X POST http://localhost:8000/api/login \
     -H "Content-Type: application/json" \
     -d '{
           "email": "john@example.com",
           "password": "password123"
         }'
```

---

### 2. User Profile

#### Get User Profile
```bash
curl -X GET http://localhost:8000/api/user/1
```

#### Update User Profile
```bash
curl -X POST http://localhost:8000/api/user/1 \
     -F "name=John Updated" \
     -F "jurusan=Rekayasa Perangkat Lunak" \
     -F "foto_profil=@/path/to/image.jpg" \
     -F "_method=PUT"
```

#### Get User Portfolio Count
```bash
curl -X GET http://localhost:8000/api/user/1/portofolio-count
```

#### Get User Certification Count
```bash
curl -X GET http://localhost:8000/api/user/1/sertifikasi-count
```

---

### 3. Portfolio (Portofolio)

#### List All Portfolios
```bash
curl -X GET http://localhost:8000/api/portofolio
```

#### Create Portfolio
```bash
curl -X POST http://localhost:8000/api/portofolio \
     -F "user_id=1" \
     -F "judul=My Awesome Project" \
     -F "deskripsi=Built a profiling system" \
     -F "kategori=Web Development" \
     -F "nilai=A" \
     -F "jenis_porto=Individual" \
     -F "tools=VS Code" \
     -F "teknologi=Laravel, React Native" \
     -F "thumbnail=@/path/to/thumb.png"
```

#### Show Portfolio
```bash
curl -X GET http://localhost:8000/api/portofolio/1
```

#### Delete Portfolio
```bash
curl -X DELETE http://localhost:8000/api/portofolio/1
```

---

### 4. Certification (Sertifikasi)

#### List All Certifications
```bash
curl -X GET http://localhost:8000/api/sertifikasi
```

#### Create Certification
```bash
curl -X POST http://localhost:8000/api/sertifikasi \
     -F "user_id=1" \
     -F "nama_sertifikat=Certified Developer" \
     -F "lembaga_penerbit=Global Tech" \
     -F "tanggal_terbit=2024-05-01" \
     -F "nomor_sertifikat=CERT-12345" \
     -F "deskripsi=Advanced Laravel certification" \
     -F "tools=PHP" \
     -F "kategori=IT" \
     -F "jurusan=RPL" \
     -F "file_sertifikat=@/path/to/cert.pdf"
```

#### Show Certification
```bash
curl -X GET http://localhost:8000/api/sertifikasi/1
```

#### Delete Certification
```bash
curl -X DELETE http://localhost:8000/api/sertifikasi/1
```

## Setup Instructions

See [GEMINI.md](./GEMINI.md) for detailed architecture, tech stack, and environment setup instructions.
