1. SQL Injection

Perbedaan: Menargetkan basis data — input manipulatif mengubah kueri SQL.

Mitigasi: Prepared statements / parameterized queries; validasi input; akun DB least privilege; jangan tampilkan error DB ke user.

2. Cross-Site Scripting (XSS)

Perbedaan: Menargetkan browser korban — skrip berbahaya dieksekusi di klien.

Mitigasi: Escape/encode output sesuai konteks (htmlspecialchars), gunakan template auto-escape, aktifkan CSP, set cookie HttpOnly.

3. Kerentanan Upload (Insecure File Upload)

Perbedaan: Menargetkan penyimpanan/eksekusi file di server — unggah file berbahaya (.php, shell).

Mitigasi: Validasi MIME & e