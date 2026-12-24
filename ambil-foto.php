<?php
// Jalankan sekali: php ambil-foto.php  (unduh foto Wikimedia Commons, lebar sekitar 960px)
function ambil($url) {
    $curl = PHP_OS_FAMILY === 'Windows' ? 'curl.exe' : 'curl';
    $tmp = tempnam(sys_get_temp_dir(), 'tp');
    $p = proc_open([$curl, '-sS', '-L', '-f', '-m', '60', '-A', 'TapakinDemo/1.0 (proyek belajar)', '-o', $tmp, $url], [2 => ['pipe', 'w']], $pipa);
    $out = [$p ? trim(stream_get_contents($pipa[2])) : 'curl tidak bisa dijalankan'];
    $kode = $p ? proc_close($p) : 1;
    $isi = $kode === 0 ? file_get_contents($tmp) : false;
    @unlink($tmp);
    if ($isi === false) echo '      alasan: '.implode(' ', $out)."\n";
    return $isi;
}
foreach (['Pantai Lampuuk','Pantai Lhoknga','Tugu Kilometer Nol','Pulau Rubiah','Kapal PLTD Apung','Taman Sari Gunongan','Benteng Indrapatra','Air Terjun Suhom','Pantan Terong','Taman Nasional Gunung Leuser'] as $nama) {
    $file = __DIR__.'/public/img/'.strtolower(str_replace(' ', '-', $nama)).'.jpg';
    if (file_exists($file)) continue;
    $q = http_build_query(['action'=>'query','format'=>'json','generator'=>'search','gsrnamespace'=>6,'gsrlimit'=>1,
        'gsrsearch'=>"$nama filetype:bitmap",'prop'=>'imageinfo','iiprop'=>'url','iiurlwidth'=>960]);
    $r = json_decode((string) ambil("https://commons.wikimedia.org/w/api.php?$q"), true);
    $info = current($r['query']['pages'] ?? [])['imageinfo'][0] ?? null;
    $img = $info ? ambil($info['thumburl']) : false;
    if ($img) { file_put_contents($file, $img); echo "OK    $nama  (sumber: {$info['descriptionurl']})\n"; }
    else echo "GAGAL $nama".($r !== null && !$info ? " (foto tidak ditemukan)" : "")."\n";
    sleep(1);
}