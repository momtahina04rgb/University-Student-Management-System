USMS PROJECT - SETUP GUIDE (BANGLA)

১) ZIP extract করে USMS folder-টি C:\xampp\htdocs\ এর ভিতরে রাখুন।
২) XAMPP Control Panel থেকে Apache এবং MySQL Start করুন।
৩) http://localhost/phpmyadmin খুলুন।
৪) নতুন database তৈরি করুন: university student management system
   Database name-এ space সহ নামটি হুবহু লিখুন।
৫) Import tab থেকে database/university_student_management_system.sql import করুন।
৬) http://localhost/USMS/ খুলুন।

DATABASE CONFIG:
config/config.php ফাইলে DB_HOST, DB_NAME, DB_USER, DB_PASS আছে।
Local XAMPP default: localhost / root / blank password।
Free hosting-এ যাওয়ার সময় hosting provider-এর দেওয়া database host, name,
username, password বসাতে হবে। Hosting panel-এ database name সাধারণত prefix-সহ হয়।

REGISTRATION:
Student: database-এর student table-এ থাকা Student_ID এবং সেই record-এর Email দিতে হবে।
Teacher: teacher table-এর Teacher_ID এবং Email দিতে হবে।
তারপর username ও password তৈরি করে login করুন।
Password hash আকারে users table-এ সংরক্ষিত হয়।

ADMIN:
আপনার SQL dump-এ momtahinanahal নামে একটি admin account আছে, তবে dump-এ থাকা
password hash-এর plaintext password এই ফাইল থেকে জানা যায় না। নিরাপত্তার জন্য
phpMyAdmin-এ users table-এ নতুন admin password hash সেট না করে পুরোনো password
অনুমান করবেন না। চাইলে পরে secure one-time admin setup যোগ করা যাবে।

IMPORTANT:
- SQL dump-এ enrollment table তৈরি হয়নি বলে dump-এ error comments আছে; এই project
  enrollment table ব্যবহার করে না।
- Student dashboard-এ department-এর course list দেখায়; enrollment data না থাকায়
  individual course enrollment দাবি করে না।
- Registration শুধু বিদ্যমান student/teacher ID এবং email মিললে হয়।
- Online public launch-এর আগে admin credentials reset করুন, HTTPS চালু করুন,
  database credentials নিরাপদে রাখুন এবং production backup নিন.
