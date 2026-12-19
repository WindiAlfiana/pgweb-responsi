<?php
// Jalankan dari terminal: php tools/import.php data/fasilitas.json
if(PHP_SAPI !== 'cli'){http_response_code(403);exit;}
require __DIR__.'/../config.php';
if($argc!==2) exit("Gunakan: php tools/import.php data/fasilitas.json\n");
$data=json_decode(file_get_contents($argv[1]),true,512,JSON_THROW_ON_ERROR);
if(!isset($data['elements']) || !is_array($data['elements'])) exit("File harus JSON mentah Overpass.\n");
$pdo=db(); $pdo->beginTransaction();
$q=$pdo->prepare('INSERT INTO fasilitas(osm_id,nama,kategori,alamat,telepon,latitude,longitude,sumber,tanggal_data) VALUES (?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE nama=VALUES(nama),kategori=VALUES(kategori),alamat=VALUES(alamat),telepon=VALUES(telepon),latitude=VALUES(latitude),longitude=VALUES(longitude),sumber=VALUES(sumber),tanggal_data=VALUES(tanggal_data)');
$n=0; $skip=0; $date=substr($data['osm3s']['timestamp_osm_base']??date('Y-m-d'),0,10);
try {foreach($data['elements'] as $e){
 $t=$e['tags']??[]; $name=trim($t['name']??''); $lat=$e['lat']??$e['center']['lat']??null; $lon=$e['lon']??$e['center']['lon']??null;
 if(($t['amenity']??'')==='hospital'||($t['healthcare']??'')==='hospital') $cat='Rumah Sakit';
 elseif(($t['amenity']??'')==='fire_station') $cat='Pemadam Kebakaran';
 elseif(preg_match('/BPBD|Badan Penanggulangan Bencana Daerah/i',$name)) $cat='BPBD';
 elseif(($t['emergency']??'')==='rescue_station'||preg_match('/Basarnas|Kantor SAR|Pos SAR/i',$name)) $cat='SAR';
 else {$skip++;continue;}
 if($name===''||!is_numeric($lat)||!is_numeric($lon)||$lat< -9||$lat> -7||$lon<109||$lon>112){$skip++;continue;}
 $addr=$t['addr:full']??implode(', ',array_filter([$t['addr:street']??'', $t['addr:housenumber']??'', $t['addr:city']??'']));
 $id=$e['type'].'/'.$e['id'];
 $q->execute([$id,$name,$cat,$addr,$t['contact:phone']??$t['phone']??'', $lat,$lon,'https://www.openstreetmap.org/'.$id,$date]);$n++;
 }$pdo->commit();}catch(Throwable $ex){$pdo->rollBack();throw $ex;}
 echo "Diproses: $n; dilewati: $skip. Periksa duplikasi nama, kategori, koordinat, dan kontak sebelum publikasi.\n";
