# Admin Backend

Backend Express untuk panel admin GriyaGata.

## Persiapan

1. Copy `.env.example` ke `.env`
2. Sesuaikan kredensial MySQL dan `JWT_SECRET`
3. Jalankan migrasi tabel manual menggunakan `schema.sql`:
   ```sql
   SOURCE schema.sql;
   ```
4. Jika ingin mengatur kata sandi admin baru, jalankan:
   ```bash
   node hash-password.js "Admin123!"
   ```
   lalu gunakan nilai hash untuk memasukkan akun admin ke tabel `admin_users`.
5. Install dependensi:
   ```bash
   npm install
   ```

## Menjalankan

```bash
npm run dev
```

API akan tersedia di `http://localhost:4000/api`.

## Endpoints utama

- `POST /api/auth/login`
- `GET /api/users`
- `POST /api/users`
- `PUT /api/users/:id`
- `DELETE /api/users/:id`
- `GET /api/payments`
- `GET /api/stats`
- `GET /api/users/export`
