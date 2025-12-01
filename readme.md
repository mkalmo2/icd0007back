Tagarakendus

Kataloogis "todo" on JavaScripti rakendus, mis võimaldab
nimekirja uusi kirjeid lisada. Praegu käib see välise tagarakenduse vastu.
Peaksite tegema kohaliku tagarakenduse Php-s.<br><br>

Rakenduse käivitamiseks käivitage Php arendusserver:
  
  ```
  > php -S localhost:8080
  ```

1. Failis api/api.php on tagarakendusega alustatud ja seal on tehtud kõigi 
   kirjete väljastamise osa. <br><br>

   Teil on kasutada klass ItemDao.php, milles on andmebaasi osa teie eest ära tehtud.<br><br>

   Tagarakenduse testimiseks on soovitatav kasutada Postmani või mõnda
   muud sarnast rakendust.<br><br>

   Fails dao.js peaksite ära muutma konstandi baseUrl,
   et JavaScripti rakendus pöörduks kohaliku tagarakenduse poole.<br><br>

2. Lisage rakendusele kirjete tehtuks märkimise võimalus.
   ItemDao.php klassis on selleks meetod markAsDone().<br><br>

3. Lisage rakendusele uue kirje sisestamise võimalus.<br><br>

   Post päringuga saadetud sisu saate Php-s lugeda nii:
   
      ```
      $jsonAsText = file_get_contents('php://input');
      ```

   Teksti kujul oleva Json-i saate objektiks teisendada nii:

      ```
      $object = json_decode($jsonAsText);
      ```

   ItemDao.php klassis on selleks meetod addItem().<br><br>

4. Lisage rakendusele kirjete kustutamise võimalus.
   ItemDao.php klassis on selleks meetod deleteItem().

Seletused ja lahendused: https://youtu.be/pIVmyOZD1A8
