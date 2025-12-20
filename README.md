<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

You may also try the [Laravel Bootcamp](https://bootcamp.laravel.com), where you will be guided through building a modern Laravel application from scratch.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## Package Installed
composer require barryvdh/laravel-dompdf
composer require openai-php/client
composer require openai-php/laravel

## Installation
npm install
composer install

php artisan serve
php artisan migrate
php artisan config:clear

## APP KEY
php artisan key:generate

php artisan config:clear
php artisan cache:clear

## Seeder
php artisan db:seed --class=AcademicYearSeeder
php artisan db:seed --class=RoleSeeder
php artisan db:seed --class=AdminSeeder
php artisan db:seed --class=TrackSeeder
php artisan db:seed --class=ClusterSeeder
php artisan db:seed --class=CoreSubjectSeeder
php artisan db:seed --class=ElectiveSeeder
----set a cluster---
php artisan db:seed --class=StudentSeeder
php artisan db:seed --class=TeacherSeeder 
 
## Query on MySQL for max pocket when seeding
SET GLOBAL max_allowed_packet = 1073741824; 

php artisan rag:process storage/app/documents/manual.txt

## manual.txt:
NABUA NATIONAL HIGH SCHOOL
Senior High School Department
Official Information and Enrollment Manual
-----------------------------------------------------

1. SCHOOL OVERVIEW
Nabua National High School (NNHS) is a public secondary school located in San Miguel, Nabua, Camarines Sur, Philippines.
It was established in 1956 and is known as one of the leading public secondary institutions in the Bicol Region.
NNHS offers both Junior and Senior High School education under the Department of Education (DepEd) K–12 program.

2. SCHOOL LOCATION AND CONTACT INFORMATION
Address: Nabua National High School, San Miguel, Nabua, Camarines Sur
Contact Number: (054) 288-1234 / (054) 288-3758
Official Email: nnhsenrollment@nnhs.edu.ph
Facebook Page: https://www.facebook.com/NabuaNHS
Official SHS Portal: https://nnhs-shs.my.canva.site
School ID: 302001

3. MISSION AND VISION
Vision:
Nabua National High School envisions producing globally competitive, well-rounded, and value-oriented learners equipped with 21st-century skills.
Mission:
To provide quality secondary education through effective instruction, community partnership, and relevant learning experiences that prepare students for higher education, employment, and lifelong learning.

4. SCHOOL YEAR 2025–2026
The school year begins on October 20, 2025, and ends on September 20, 2026.
Enrollment for Senior High School opens on June 1, 2025.

5. ENROLLMENT SCHEDULE
Online registration: June 1 – September 15, 2025
Validation of documents: September 16–30, 2025
Classes start: October 20, 2025

6. ENROLLMENT REQUIREMENTS
Students must provide the following documents for official enrollment:
- Learner Reference Number (LRN)
- Birth Certificate (PSA copy)
- Report Card or Form 138
- Certificate of Good Moral Character
- Two (2) 1x1 ID photos

7. ELIGIBILITY
- Incoming Grade 11 students must have successfully completed Grade 10.
- Transferees from other schools must present their SF-10 (Form 137) and Certificate of Good Moral Character.

8. ENROLLMENT PROCESS
a. Go to the official NNHS enrollment portal or visit the Registrar’s Office.
b. For online admission, enter your Learner Reference Number (LRN) and password to create or log in to your student account.
c. Fill in your personal details such as First Name, Last Name, Sex, Date of Birth, and Contact Information.
d. Select your preferred Track and Strand (e.g., STEM, ABM, HUMSS, GAS, TVL).
e. Upload scanned copies of required documents (if applicable).
f. Review all information carefully before submitting your enrollment form.
g. Wait for confirmation from the registrar via email or SMS.

9. TRACKS AND STRANDS OFFERED
A. Academic Track:
   - STEM (Science, Technology, Engineering, Mathematics)
   - ABM (Accountancy, Business, and Management)
   - HUMSS (Humanities and Social Sciences)
   - GAS (General Academic Strand)

B. Technical-Vocational-Livelihood (TVL) Track:
   - ICT (Information and Communications Technology)
   - HE (Home Economics)
   - IA (Industrial Arts)
   - Agri-Fishery

10. SCHOOL FACILITIES
Nabua National High School provides:
- Well-equipped classrooms for JHS and SHS students
- Computer and science laboratories
- Workshop rooms for Industrial Arts and TVL
- Learning Resource Center (Library)
- School canteen and student center
- Covered court for school events and physical education
- Guidance and registrar offices

11. ONLINE SERVICES
- Enrollment and registration are available via the NNHS Senior High School Portal.
- Students can log in with their LRN and password.
- Password resets can be requested from the school administrator or registrar.
- Official announcements and updates are posted on the school’s Facebook Page and official website.

12. FREQUENTLY ASKED QUESTIONS (FAQ)
Q: What is an LRN?
A: LRN stands for Learner Reference Number. It is a 12-digit number issued by DepEd for every student in the Philippines.

Q: Can I enroll without a Form 138?
A: You may proceed with conditional enrollment but must submit your Form 138 before classes begin.

Q: How do I recover my LRN?
A: Visit your previous school or contact your school registrar to retrieve your LRN.

Q: How do I log in to the enrollment portal?
A: Go to the NNHS enrollment site and enter your LRN and password. If this is your first time, you will be asked to create a password.

Q: What if I forget my password for the enrollment portal?
A: Please visit the registrar or the system administrator to have your password reset.

Q: Who can I contact for questions about enrollment?
A: You can contact the NNHS Registrar’s Office via nnhsenrollment@nnhs.edu.ph or visit the school campus in Nabua, Camarines Sur.

13. HISTORY AND BACKGROUND
Nabua National High School was founded in 1956 as part of the educational expansion program in Camarines Sur. It has since grown into one of the most recognized secondary schools in the Bicol Region.
Over the decades, NNHS has produced outstanding alumni in various fields of education, public service, and engineering.
The school continues to uphold DepEd’s mission of accessible, quality, and transformative education.

14. COMMUNITY ENGAGEMENT
NNHS actively participates in community outreach programs, environmental advocacy, and local events in coordination with the LGU Nabua.
The school also supports DepEd initiatives such as Brigada Eskwela, school-based feeding programs, and youth leadership training.

15. SUMMARY
Nabua National High School (NNHS) is a public secondary institution located in Nabua, Camarines Sur.
It offers quality education through Junior and Senior High School programs, with complete Academic and TVL tracks.
Enrollment for the 2025–2026 school year starts June 1, 2025.
For assistance, contact the NNHS Registrar or visit the official Facebook page.

-----------------------------------------------------
END OF MANUAL
