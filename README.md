# Dokumentasi Test Kokola Group Programmer

Nama : Fiyo Agatha Putra  
Posisi : Staff Management Information System  
Tanggal : 6 Agustus 2025


## A.	SOAL
Soal 1 : Menampilkan database yang diberikan dan memberi fungsi tambah data ke data dengan AJAX.  
Soal 2 : Mencari lokasi index string dengan PHP dari inputan user dari kalimat yang disediakan. 

##  B.	FITUR
1.	Project mampu mengkoneksikan project dengan database yang diberikan
2.	Project mampu menampilkan isi data dari database yang diberikan
3.	Project mampu membuat fitur tambah data ke data dari database yang ditampilkan
4.	Project mampu membuat fitur tambah tanpa reload dengan AJAX
5.	Project mampu mencari lokasi index string inputan user dari kalimat yang “KOKOLA GROUP, Gresik, Indonesia”

## C.	TEKNOLOGI
•	Frontend : HTML, Blade, Javascript, AJAX, Tailwind, & Vite.  
•	Backend : Laravel v11, & PHP.

## D.	STRUKTUR FOLDER/FILE
Folder:  
•	App/Http/Controllers  
•	App/Models  
•	Public/Images  
•	Resources/JS  
•	Resources/JS/Components  
•	Resources/Views  
•	Resources/Views/Layout  
•	Resources/Views/Pages  
•	Resources/Views/Partials  
•	App/Routes  

File:  
•	PlantProductController.php  
•	MPlant.php  
•	MPlantProduct.php  
•	MProduct.php  
•	logo-kokola.jpg  
•	app.js  
•	bootstrap.js  
•	plantsProductForm.js  
•	app.blade.php  
•	data.blade.php  
•	form.blade.php  
•	soal-2.blade.php  
•	web.php  
•	.env  
•	package.json  
•	tailwind.config.js  
•	vite.config.js  

## E.	ALUR KERJA
1.	Soal 1  
•	User membuka halaman /soal-1  
•	User pilih Plant, dan Product atau Produk baru (jika tambah nama produk baru)  
•	Saat submit, data dikirim via fetch() ke route POST /store  
•	Server merespons (sukses/gagal)  
•	Respons ditampilkan di bawah form  
•	Form direset (tanpa reload halaman)  
•	User membuka halaman /soal-1-view untuk melihat tampilan data  
2.	Soal 2  
•	User membuka halaman /soal-2  
•	User mengisi kata atau karakter yang ingin dicari dari kalimat  
•	Akan ditampilkan lokasi index string yang dicari  
•	User dapat klik tombol reset untuk memulai ulang dan mengosongkan form  

## F.	TESTING
1.	Soal 1  
•	Uji tambah data dari Product  
•	Uji tambah data dari Produk Baru  
•	User tidak mengisi dan memilih product  
•	Data muncul di /soal-1-view  
2.	Soal 2  
•	User menginput OLA dan klik submit  
•	User menginput yang tidak ada di kalimat  
•	User klik reset
 
