# Prompt-et e përdorura me AI agent-ët — Rent a Car Luxury (Grupi 46)

> Opsioni A i projektit kërkon që kodi **dhe** prompt-et e përdorura gjatë ndërtimit të aplikacionit
> me ndihmën e AI agent-ëve (p.sh. Claude Code, Cursor, Copilot) të jenë në repository.
> Më poshtë janë prompt-et kryesore, të grupuara sipas funksionalitetit. Janë rikonstruktuar/përmbledhur
> nga puna e grupit gjatë zhvillimit; disa janë parafrazuar për qartësi.

## 1. Struktura dhe baza e të dhënave
- "Krijo një aplikacion PHP (pa framework) për rezervimin e veturave luksoze me XAMPP/MySQL. Dua tabela
  `users`, `veturat`, `rezervimet`, `kontakti`, `login_logs`, `remember_tokens`. Lidhja me databazën me PDO
  në një skedar `db.php` të vetëm."
- "Gjenero `SQLdump.sql` me kategoritë LUXURY, PREMIUM-LUXURY dhe ULTRA-LUXURY dhe disa vetura shembull
  me çmim ditor."

## 2. Autentikimi dhe rolet
- "Shto regjistrim (`Regjistrohu.php`) me validim të fushave, hash të fjalëkalimit me `password_hash`,
  dhe upload të fotos së patentës. Shto login (`Kyqu.php`) me `password_verify` dhe `session_regenerate_id`."
- "Dua dy role: `user` dhe `admin`. Vetëm `admin@gmail.com` të jetë super-admin që mund të ndryshojë rolet.
  Bëj një `includes/auth.php` me funksionet `requireLogin()`, `requireAdmin()`, `currentUser()`."
- "Shto funksionalitetin 'Më mbaj mend' me cookie `remember_token` dhe tabelën `remember_tokens`."

## 3. Fluksi i rezervimit (biznes logjika)
- "Në `index.php` përdoruesi zgjedh datat dhe lokacionin; ruaji në sesion. Në `luxury.php`/`premium-luxury.php`/
  `ultra-luxury.php` zgjedh veturën dhe ruaj zgjedhjen në cookie (`makina_fundit`, `makina_cmimi`,
  `makina_vetura_id`)."
- "Në `KonfirmoRezervimin.php` llogarit numrin e ditëve dhe totalin, trego çmimin edhe në USD/GBP përmes një
  API të këmbimit valutor, dhe dërgo email konfirmimi me SMTP."

## 4. Paneli admin
- "Bëj `admin-dashboard.php` me CRUD për përdorues, vetura, rezervime dhe mesazhe. Shto endpoint AJAX
  `ajax/vehicle_action.php` për fshirjen e veturave."

## 5. Forma e kontaktit dhe faqet statike
- "Shto `Kontakti.php` me formë që ruan mesazhin në DB dhe dërgon email. Shto `Rreth-Nesh.php`."

## 6. Prompt-et gjatë fazës së testimit të sigurisë (Projekti 2)
- "Analizo gjithë kodin burim dhe listo të paktën 10 dobësi/mangësi që mund të shfrytëzohen me Burp Suite
  (autorizim, session, biznes-logjikë, validim inputi, konfigurim, API)."
- "Rregullo dobësitë e konfirmuara: çmimi të llogaritet gjithmonë në server nga databaza, shto header-at e
  sigurisë dhe HttpOnly/SameSite te cookie-t, enkodo input-et e reflektuara, hiq mesazhet verbose të gabimeve."

---
_Shënim: prompt-et e mësipërme janë dokumentim i procesit; outputi i gjeneruar u rishikua dhe u përshtat
manualisht nga anëtarët e Grupit 46._
