# NFR-01: امنیت (Security Requirements)

## موخه (Objective)

سیستم باید د مریضانو، ډاکټرانو او اداري معلوماتو محرمیت، بشپړتیا او شتون (Confidentiality, Integrity, Availability) یقیني کړي، تر څو د روغتیايي معلوماتو نړیوالو امنیتي معیارونو سره بشپړ مطابقت ولري.

## د امنیتي ساحې تعریف (Security Scope)

سیستم باید لاندې امنیتي اړتیاوې پوره کړي:

### 1. Data Protection & Encryption

- ټول معلومات باید د HTTPS (TLS 1.2 یا پورته) له لارې انتقال شي
- Sensitive data باید encrypted ذخیره شي:
  - Passwords (hashed & salted)
  - Patient personal data
- Database backups هم باید encrypted وي

### 2. Access Control & Authorization

- Role-Based Access Control (RBAC) تطبیق شي
- هر کاروونکی یوازې د خپل رول مطابق معلوماتو ته لاسرسی ولري
- Unauthorized access باید په بشپړ ډول منع شي

### 3. Authentication Security

- Strong password policy:
  - Minimum length
  - Complexity rules
- Account lockout د څو ناکامو login هڅو وروسته
- Optional Two-Factor Authentication (2FA)

### 4. Audit Logs & Monitoring

- ټول مهم فعالیتونه باید log شي:
  - Login / Logout
  - Data creation / update / delete
  - Role changes
- Audit logs باید immutable وي (نه بدلېدونکي)
- Log access یوازې Admin ته محدود وي

### 5. Data Privacy & Compliance

- د مریضانو معلومات باید محرم وساتل شي
- Compliance with:
  - GDPR principles (Data minimization, consent)
  - HIPAA guidelines (Healthcare data protection)
- Patient data باید پرته له اجازې share نه شي

### 6. Vulnerability Protection

- Protection against:
  - SQL Injection
  - Cross-Site Scripting (XSS)
  - Cross-Site Request Forgery (CSRF)
- Secure input validation (server-side)

### 7. Backup & Recovery Security

- Regular automated backups
- Secure backup storage
- Disaster recovery plan د data loss مخنیوي لپاره

## د منل کېدو معیارونه (Acceptance Criteria)

- ✅ ټولې communication channels باید HTTPS وي
- ✅ Passwords باید plaintext کې ذخیره نه شي
- ✅ Unauthorized access attempts باید block او log شي
- ✅ OWASP security scan کې critical vulnerabilities صفر وي
- ✅ Audit logs باید complete او tamper-proof وي
- ✅ Patient data leakage صفر tolerance ولري

## تخنیکي او معیاري یادښتونه (Technical Notes)

- Use of security middleware
- Token-based authentication (JWT/OAuth2)
- Regular security updates او patching
- Principle of Least Privilege تطبیق