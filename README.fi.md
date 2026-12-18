# 🥅 Sählykerhon tulospalvelu

Kevyt verkkosovellus salibandyotteluiden kirjaamiseen ja ottelu- sekä pelaajatilastojen tarkasteluun. Sovellus on toteutettu ilman PHP- tai JavaScript-frameworkia. Backend käyttää PHP:tä ja MySQL-tietokantaa, Frontend puhdasta JavaScriptiä, HTML:ää ja CSS:ää.

Sovellus on tarkoitettu kerholle tai ryhmälle, jossa pelataan kahden joukkueen välisiä otteluita. Ylläpitäjä hallinnoi pelaajia, kokoonpanoja ja pelitapahtumia. Peruskäyttäjät voivat tarkastella tilastoja.

## ✨ Ominaisuudet

- **Käyttöoikeudet roolin mukaan**
  - Ylläpitäjä: pelaajien ja käyttäjätilien hallinta, peliasetusten määrittäminen, kokoonpanojen hallinta sekä ottelun kirjaaminen.
  - Peruskäyttäjä: otteluhistorian ja tilastojen tarkastelu.
- **Pelaajien hallinta**
  - Pelaajien lisääminen ja nimien hallinta.
  - Pelaajan poistaminen aktiivisesta kokoonpanosta.
  - Pelaajan anonymisointi siten, että aiemmat ottelutilastot säilyvät; nimen voi myöhemmin palauttaa.
- **Kokoonpanojen hallinta**
  - Pelaajien sijoittaminen jompaankumpaan joukkueeseen kulloistakin ottelua varten.
  - Ottelun aloittaminen, kun molemmissa joukkueissa on vähintään yksi pelaaja.
  - Kokoonpanon muokkaaminen ottelun valmistelun tai käynnissä olevan ottelun aikana sovelluksen sääntöjen mukaisesti.
- **Ottelun reaaliaikainen kirjaaminen**
  - Maalien lisääminen ja peruuttaminen.
  - Joukkueiden ja erien tulosten tarkastelu.
  - Joukkueen maalimäärän nollaaminen käynnissä olevassa erässä.
  - Seuraavan erän aloittaminen, ottelun jatkaminen ja päättäminen.
- **Tilastot**
  - Päättyneiden otteluiden selaaminen kauden ja asetuksissa määritetyn viikonpäivän mukaan.
  - Ottelutulosten, maalien ja eräkohtaisten tietojen tarkastelu.
  - Pelaajien maalitilastot sekä joukkueiden kokonaismaalit ja otteluvoitot.
- **Asetukset**
  - Erän voittoon tarvittavan maalimäärän määrittäminen.
  - Pelipäivien viikonpäivien määrittäminen.
  - Ylläpitäjä- ja peruskäyttäjätilien hallinta.
- **Käyttäjätilin tuki**
  - Ylläpitäjän salasanan palautus sähköpostitse (vaatii SMTP-asetukset).
- **Tietoturva**
  - Salasanojen tiivistäminen ja tarkistaminen.
  - Istuntoihin perustuvat roolitarkistukset ja istuntoevästeiden suojaus.
  - CSRF-tunnisteet lomakkeissa, jotka muuttavat tietoja.
  - Parametrisoidut tietokantakyselyt.
  - Tietoturvaan liittyvät HTTP-vastausotsakkeet.

## 🧱 Projektin rakenne

Projekti on jaettu vastuualueiden mukaan. `index.php` toimii sovelluksen pääsisäänkäyntinä: se tarkistaa istunnon käyttäjäroolin ja ohjaa käyttäjän oikealle sivulle.

```text
Sahlyn-tulospalvelu/
├── Autentikointi/              # Kirjautumisen ja ylläpitäjän oikeuksien tarkistukset
│   ├── admin_auth.php
│   └── auth.php
├── assets/                     # Kuvakkeet, favicon ja muut visuaaliset tiedostot
├── components/                 # Jaetut käyttöliittymäkomponentit ja ottelutietojen rajapinta
│   ├── dialog.php
│   ├── header.php
│   ├── match_details.php
│   └── navbar.php
├── config/                     # Sovelluksen ja sähköpostin asetukset
│   ├── config.php
│   └── mail.php.example.php
├── css/                        # Sivujen ja komponenttien tyylitiedostot
├── database/
│   ├── db.php                  # MySQL-yhteys
│   └── sahlyn_tulospalvelu.sql # Tietokannan rakenne ja oletusasetukset
├── Evaste/
│   └── session.php             # Istuntojen, CSRF-suojauksen ja tietoturvaotsakkeiden määritys
├── functions/                  # Pelaajien ja asetusten käsittely
│   ├── asetukset.php
│   └── pelaajat.php
├── js/                         # JS- apufunktiot
├── sivustot/                   # Sovelluksen sivut
│   ├── Asetukset.php
│   ├── pelaajat.php
│   ├── Pelitila.php
│   ├── tieto.php
│   └── Tilastot.php
├── vendor/                     # Composer-riippuvuudet (PHPMailer)
├── index.php                   # Sovelluksen sisäänkäynti/reititin
├── login.php
├── logout.php
├── reset.php                   # Ylläpitäjän salasanan palautus
└── composer.json
```

## ⚙️ Vaatimukset ja asetukset

### Vaatimukset

- PHP 8.0 tai uudempi.
- MySQL 8.4 (toimitetun SQL-tiedoston kommentissa mainitaan MySQL 8.4).
- PHP:tä tukeva web-palvelin, esimerkiksi Apache.
- PHP:n `mysqli`-laajennus.
- Composer PHPMailer-riippuvuuden ja muiden Composer-pakettien asentamiseen.
- Salasanan palautussähköposteja varten Gmail-tili sovellussalasanalla tai yhteensopiva SMTP-palvelu (nykyinen toteutus käyttää Gmail SMTP:tä).

### Tietokanta

1. Luo tietokanta tuomalla `database/sahlyn_tulospalvelu.sql` phpMyAdminilla tai MySQL-komentoriviltä.
2. SQL-tiedosto luo `sahlyn_tulospalvelu`-tietokannan ja sen taulut sekä lisää kaksi oletusjoukkuetta (`Punaiset` ja `Mustat`) ja peliasetusrivin.
3. Muokkaa `config/config.php`-tiedoston tietokantayhteyden tiedot ja sovelluksen julkinen perusosoite.

Esimerkki asetuksista:

```php
return [
    "db_host" => "localhost",
    "db_name" => "sahlyn_tulospalvelu",
    "db_user" => "tietokantakayttaja",
    "db_password" => "tietokannan_salasana",
    "app_base_url" => "https://example.com/sahlyn-tulospalvelu"
];
```

`app_base_url`-arvon tulee osoittaa sovelluksen juureen. Osoitteessa ei saa olla kyselyparametreja eikä fragmenttia. Arvoa käytetään salasanan palautuslinkkien muodostamiseen.

> **Tärkeää:** SQL-tiedosto ei luo käyttäjätiliä. Luo käyttäjätilit projektin hyväksytyn käyttöönottotavan mukaisesti ennen sovelluksen avaamista käyttäjille. Älä käytä julkisesti tunnettua tai kovakoodattua oletussalasanaa.

### Composer ja sähköpostiasetukset

Asenna Composer-riippuvuudet projektin juurihakemistossa:

```bash
composer install
```

Ota ylläpitäjän salasanan palautussähköpostit käyttöön seuraavasti:

1. Kopioi `config/mail.php.example.php` tiedostoksi `config/mail.php`.
2. Lisää `config/mail.php`-tiedostoon SMTP-tilin tiedot ja lähettäjän tiedot.
3. Varmista, ettei `config/mail.php` päädy versionhallintaan ja että PHP-sovellus pystyy lukemaan tiedoston.

Esimerkkitiedosto on määritetty Gmail SMTP:tä varten. Sovellus käyttää Gmailin sovellussalasanaa ja lähettää viestit `smtp.gmail.com`-palvelimen kautta `STARTTLS`-suojauksella portissa `587`. Älä lisää oikeita tunnuksia esimerkkitiedostoon tai versionhallintaan.

Esimerkki asetuksista:

```php
return [
    "username" => "your_email@gmail.com",
    "app_password" => "app_password",
    "from_email" => "your_email@gmail.com",
    "from_name" => "Salibandy tulospalvelu"
];
```

Jos sähköpostia ei ole määritetty, sovelluksen muut toiminnot ovat edelleen käytettävissä, mutta salasanan palautusviestejä ei lähetetä.

## 🚀 Käyttöönotto

1. Kloonaa tai kopioi repositorio web-palvelimen dokumenttihakemistoon.
2. Tuo `database/sahlyn_tulospalvelu.sql` MySQL-tietokantaan.
3. Päivitä tietokantayhteyden tiedot ja `app_base_url` tiedostossa `config/config.php`.
4. Asenna riippuvuudet komennolla `composer install`.
5. Luo ensimmäinen ylläpitäjätili projektin hyväksytyn käyttöönottotavan mukaisesti.
6. (Valinnainen) Määritä `config/mail.php`, jos salasanan palautus sähköpostitse halutaan käyttöön.
7. Avaa sovellus web-palvelimen kautta, esimerkiksi:

   `http://localhost/sahlyn-tulospalvelu`

Paikalliseen kehitykseen sopii esimerkiksi XAMPP- tai WAMP-ympäristö. Sovellusta tulee käyttää web-palvelimen kautta; PHP-tiedostojen avaaminen suoraan tiedostojärjestelmästä ei toimi.

## 🎮 Ottelun kulku

1. Ylläpitäjä lisää pelaajat **Asetukset**-sivulla.
2. **Pelaajat**-sivulla ylläpitäjä jakaa pelaajat kahteen joukkueeseen kyseistä ottelua varten.
3. Ylläpitäjä aloittaa ottelun. Sovellus luo ensimmäisen erän.
4. **Pelitila**-sivulla ylläpitäjä kirjaa maalit, korjaa niitä tarvittaessa ja siirtyy erästä seuraavaan.
5. Ylläpitäjä päättää ottelun.
6. Päättyneet ottelut näkyvät **Tilastot**-sivulla. Käyttäjä voi suodattaa niitä kauden ja viikonpäivän mukaan sekä tarkastella ottelu- ja pelaajatilastoja.

Peliasetuksissa määritetään erän voittoon vaadittava maalimäärä sekä tilastoissa näytettävät pelipäivät. *Tietokannan oletusarvot ovat viisi maalia erän voittoon sekä tiistai, torstai ja perjantai pelipäiviksi*.

## 🗃️ Tietokannan yleiskuvaus

Toimitetun tietokantarakenteen keskeiset taulut:

| Taulu | Tarkoitus |
|---|---|
| `kayttajat` | Kirjautumistilit ja niiden roolit |
| `password_reset_tokens` | Tiivistetyt ja vanhenevat salasanan palautustunnisteet |
| `pelaajat` | Pelaajien nimet ja anonymisointitieto |
| `tiimit` | Kaksi joukkuetta |
| `kaudet` | Pelikaudet |
| `peli` | Ottelun päivämäärä, kausi ja tila |
| `peli_tiimi` | Pelaajan ja joukkueen jäsenyys yksittäisessä ottelussa |
| `erat` | Otteluun kuuluvat erät |
| `maalit` | Erän aikana kirjatut maalit |
| `peliasetukset` | Erän voittomaalimäärä ja määritetyt pelipäivät |

Ottelun tilat on määritelty tietokannassa seuraavasti: `0` (valmistelussa), `1` (käynnissä) ja `2` (päättynyt). Pelaajan joukkuetieto tallennetaan ottelukohtaisesti, jotta aiemmat maalit säilyvät siinä joukkueessa, jonka puolesta ne on tehty.

## 🔐 Tietoturva ja tuotantokäyttö

- Käytä tuotantoympäristössä HTTPS-yhteyttä.
- Luo sovellukselle erillinen MySQL-käyttäjä, jolla on vain sovelluksen tarvitsemat oikeudet. Älä käytä MySQL:n `root`-tunnusta.
- Älä tallenna tietokanta- tai SMTP-tunnuksia versionhallintaan.
- Rajoita palvelintasolla suora verkkopääsy asetustiedostoihin ja muihin ei-julkisiin projektitiedostoihin. `config/`-hakemistossa on Apachea varten `.htaccess`-sääntö, mutta muilla palvelimilla vastaavat rajoitukset tulee määrittää erikseen.
- Pidä PHP, MySQL ja Composer-riippuvuudet ajan tasalla.
- Ota tietokannasta ja sivuston tiedostoista säännölliset varmuuskopiot.
- Tarkista `sivustot/tieto.php`-tiedoston tietosuojaseloste ja korvaa siinä olevat rekisterinpitäjän ja yhteyshenkilön paikkamerkit oikeilla tiedoilla ennen todellista käyttöönottoa.

## 📝 Huomioita

- Sovelluksen käyttöliittymä ja sivujen sisältö ovat tällä hetkellä pääosin suomeksi.
- Frontend on toteutettu puhtaalla JavaScriptillä, HTML:llä ja CSS:llä; erillistä frontend-frameworkia ei tarvita.
- PHPMailer on salasanan palautustoiminnon käyttämä Composer-riippuvuus.
- SQL-tiedosto on tarkoitettu uuden tietokannan alustamiseen. Olemassa olevaan asennukseen tulee käyttää kyseiseen tietokantaan sopivaa migraatiota sen sijaan, että koko alustustiedosto tuodaan sellaisenaan vanhan tietokannan päälle.

## 🌐 Kielet

[English](README.md) | [Suomi](README.fi.md)
