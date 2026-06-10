<?php
defined('BASEPATH') OR exit('No direct script access allowed');

$route['default_controller'] = 'MainController/index';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

//============================ Home =============================================
$route['keinformatikaan/(:any)'] = 'MainController/detail_keinformatikaan/(:any)';
//Berita
$route['berita'] = 'MainController/berita';
$route['berita/(:any)'] = 'MainController/berita';
$route['berita/detail/(:any)'] = 'MainController/detail_berita/(:any)';
//Acara
$route['acara'] = 'MainController/acara';
$route['acara/(:any)'] = 'MainController/acara';
$route['acara/detail/(:any)'] = 'MainController/detail_acara/(:any)';
//Sejarah
$route['sejarah'] = 'MainController/sejarah';
//Sambutan
$route['sambutan'] = 'MainController/sambutan';
//Visi dan Misi
$route['visi-misi'] = 'MainController/visi_misi';
//Struktur Organisasi
$route['struktur-organisasi'] = 'MainController/struktur';
//Fasilitas
$route['fasilitas'] = 'MainController/fasilitas';
//Acara
$route['guru'] = 'MainController/guru';
$route['guru/(:any)'] = 'MainController/guru';
$route['guru/detail/(:any)'] = 'MainController/detail_guru/(:any)';
//Prestasi
$route['prestasi'] = 'MainController/prestasi';
//Ekstrakurikuler
$route['ekstrakurikuler'] = 'MainController/ekstrakurikuler';
$route['ekstrakurikuler/(:any)'] = 'MainController/ekstrakurikuler';
//Beasiswa
$route['beasiswa'] = 'MainController/beasiswa';
//Berkas
$route['berkas'] = 'MainController/berkas';
//Galeri
$route['galeri'] = 'MainController/galeri';
$route['galeri/(:any)'] = 'MainController/galeri';
//Pengumuman
$route['pengumuman'] = 'MainController/pengumuman';
$route['pengumuman/(:any)'] = 'MainController/pengumuman';
//Kebijakan Pengguna
$route['kebijakan-pengguna'] = 'MainController/kebijakan_pengguna';
//Kontak
$route['kontak'] = 'MainController/kontak';

//============================ Admin =============================================
//Summernote
$route['store-image'] = 'SummernoteController/upload_image';
$route['delete-image'] = 'SummernoteController/delete_image';

//Auth
$route['auth'] = 'AuthController/index';
$route['proses_login'] = 'AuthController/login';
$route['logout'] = 'AuthController/logout';

//Dashboard
$route['admin/dashboard'] = 'DashboardController/index';

//Slider
$route['admin/slider'] = 'SliderController/index';
$route['store-slider'] = 'SliderController/store';
$route['update-slider'] = 'SliderController/update_data';
$route['delete-slider/(:any)'] = 'SliderController/destroy/(:any)';

//Berita
$route['admin/news'] = 'BeritaController/index';
$route['admin/news/post-new'] = 'BeritaController/create';
$route['admin/news/post-update/(:any)'] = 'BeritaController/edit/(:any)';
$route['store-news'] = 'BeritaController/store';
$route['update-news'] = 'BeritaController/update_data';
$route['delete-news/(:any)'] = 'BeritaController/destroy/(:any)';

//Acara
$route['admin/event'] = 'EventController/index';
$route['admin/event/post-new'] = 'EventController/create';
$route['admin/event/post-update/(:any)'] = 'EventController/edit/(:any)';
$route['store-event'] = 'EventController/store';
$route['update-event'] = 'EventController/update_data';
$route['delete-event/(:any)'] = 'EventController/destroy/(:any)';

//Sejarah
$route['admin/history'] = 'HistoryController/index';
$route['update-history'] = 'HistoryController/update_data';

//Sambutan Kepala Sekolah
$route['admin/sambutan'] = 'SambutanController/index';
$route['update-sambutan'] = 'SambutanController/update_data';

//Visi Misi
$route['admin/visi-misi'] = 'VisiMisiController/index';
$route['update-visi-misi'] = 'VisiMisiController/update_data';

//Struktur Organisasi
$route['admin/struktur'] = 'StrukturController/index';
$route['update-struktur'] = 'StrukturController/update_data';

//Fasilitas
$route['admin/facilities'] = 'FacilitiesController/index';
$route['store-facilities'] = 'FacilitiesController/store';
$route['update-facilities'] = 'FacilitiesController/update_data';
$route['delete-facilities/(:any)'] = 'FacilitiesController/destroy/(:any)';

//Tenaga Kependidikan
$route['admin/teachers'] = 'TeacherController/index';
$route['admin/teachers/post-new'] = 'TeacherController/create';
$route['admin/teachers/post-update/(:any)'] = 'TeacherController/edit/(:any)';
$route['store-teachers'] = 'TeacherController/store';
$route['update-teachers'] = 'TeacherController/update_data';
$route['delete-teachers/(:any)'] = 'TeacherController/destroy/(:any)';

//Riwayat Pendidikan Guru
$route['admin/teachers/education/(:any)'] = 'EduTeacherController/index/(:any)';
$route['store-eduteachers'] = 'EduTeacherController/store';
$route['update-eduteachers'] = 'EduTeacherController/update_data';
$route['delete-eduteachers/(:any)/(:any)'] = 'EduTeacherController/destroy/(:any)/(:any)';

//Prestasi
$route['admin/achievement'] = 'AchievementController/index';
$route['store-achievement'] = 'AchievementController/store';
$route['update-achievement'] = 'AchievementController/update_data';
$route['delete-achievement/(:any)'] = 'AchievementController/destroy/(:any)';

//Keinformatikaan
$route['admin/keinformatikaan'] = 'KeinformatikaanController/index';
$route['admin/keinformatikaan/post-new'] = 'KeinformatikaanController/create';
$route['admin/keinformatikaan/post-update/(:any)'] = 'KeinformatikaanController/edit/(:any)';
$route['store-keinformatikaan'] = 'KeinformatikaanController/store';
$route['update-keinformatikaan'] = 'KeinformatikaanController/update_data';
$route['delete-keinformatikaan/(:any)'] = 'KeinformatikaanController/destroy/(:any)';

//Ekstrakurikuler
$route['admin/ekskul'] = 'EkskulController/index';
$route['store-ekskul'] = 'EkskulController/store';
$route['update-ekskul'] = 'EkskulController/update_data';
$route['delete-ekskul/(:any)'] = 'EkskulController/destroy/(:any)';

//Pengumuman
$route['admin/beasiswa'] = 'BeasiswaController/index';
$route['store-beasiswa'] = 'BeasiswaController/store';
$route['update-beasiswa'] = 'BeasiswaController/update_data';
$route['delete-beasiswa/(:any)'] = 'BeasiswaController/destroy/(:any)';

//Berkas
$route['admin/berkas'] = 'BerkasController/index';
$route['store-berkas'] = 'BerkasController/store';
$route['update-berkas'] = 'BerkasController/update_data';
$route['delete-berkas/(:any)'] = 'BerkasController/destroy/(:any)';

//Pengumuman
$route['admin/pengumuman'] = 'PengumumanController/index';
$route['store-pengumuman'] = 'PengumumanController/store';
$route['update-pengumuman'] = 'PengumumanController/update_data';
$route['delete-pengumuman/(:any)'] = 'PengumumanController/destroy/(:any)';

//Galeri
$route['admin/galeri'] = 'GaleriController/index';
$route['store-galeri'] = 'GaleriController/store';
$route['update-galeri'] = 'GaleriController/update_data';
$route['delete-galeri/(:any)'] = 'GaleriController/destroy/(:any)';

//User
$route['admin/user'] = 'UserController/index';
$route['store-user'] = 'UserController/store';
$route['update-user'] = 'UserController/update_data';
$route['update-password'] = 'UserController/update_password';
$route['delete-user/(:any)'] = 'UserController/destroy/(:any)';

//Pengaturan
$route['admin/pengaturan'] = 'UserController/pengaturan';

//Settingan 
$route['(:any)'] = 'Welcome/not_found';
$route['(:any)/(:any)'] = 'Welcome/not_found';
$route['(:any)/(:any)/(:any)'] = 'Welcome/not_found';
