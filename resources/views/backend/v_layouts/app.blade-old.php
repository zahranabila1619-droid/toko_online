<!DOCTYPE html> 
<html lang="en"> 
<head> 
    <meta charset="UTF-8"> 
    <meta name="viewport" content="width=device-width, initial-scale=1.0">  
    <title>tokoonline</title> 
</head> 
 
<body>
    <a href="{{ route('backend.beranda') }}">Beranda</a> |  <!--memanggil named route bernama backend.beranda yang didefinisikan di routes/web.php-->
    <a href="#">User</a> |  <!--href="#" pada menu User artinya link belum diarahkan ke mana-mana (placeholder, nanti diganti route('backend.user.index') atau sejenisnya).-->
    <a href="" onclick="event.preventDefault(); document.getElementById('keluar-app').submit();">Keluar</a> 
    <p></p> 
 
    <!-- @yieldAwal --> 
    @yield('content')  <!--adalah slot kosong yang akan diisi oleh halaman anak. Misalnya di file beranda.blade.php:-->
    <!-- @yieldAkhir--> 
 
    <!-- keluarApp --> 
    <form id="keluar-app" action="{{ route('backend.logout') }}" method="POST" class="d-none"> 
        @csrf <!--perintah Blade yang membuat token keamanan di dalam form. Token ini melindungi aplikasi dari serangan CSRF (Cross-Site Request Forgery).-->
    </form> 
    <!-- keluarAppEnd --> 
</body> 
</html> 