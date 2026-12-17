# 📝 Verkkosivuston siirto-ohje

Tässä ohjeessa kerrotaan, kuinka **Sahlyn-tulospalvelu** siirretään InfinityFree-palvelusta toiselle PHP- ja MySQL-tukea tarjoavalle webhotelli- palveluntarjoajalle (eli hostingiin).

Siirto koostuu sivuston tiedostojen varmuuskopioinnista, käytössä olevan tietokannan viennistä ja tuonnista, tiedostojen lataamisesta uudelle palvelimelle, asetusten päivittämisestä, verkkotunnuksen ohjaamisesta uudelle palvelimelle sekä sivuston testaamisesta.

> **Tärkeää:** Vie ja tuo käytössä oleva tietokanta tietoineen. Pelkkä tietokantarakenne ei ole varmuuskopio: se ei sisällä käyttäjiä, pelaajia, otteluita, maaleja eikä tilastoja.

## 1. 🔍 Tarkista uuden webhotellin vaatimukset

Varmista, että uusi webhotelli tarjoaa:

- PHP 8.0:n tai uudemman (tai muun version, jonka yhteensopivuus asennetun sovelluksen kanssa on varmistettu);
- Tietokannan, joka on yhteensopiva sovelluksen rakenteen kanssa. Toimitettu rakenne on tarkoitettu MySQL 8.4:lle ja käyttää InnoDB-viiteavaimia sekä laskettua saraketta;
- PHP:n `mysqli`-laajennuksen;
- FTP/SFTP-yhteyden tai tiedostonhallinnan;
- phpMyAdminin tai muun tietokannan vienti- ja tuontityökalun;
- HTTPS/SSL-tuen (valinnainen, tarvittaessa);
- Riittävästi levytilaa ja tietokantakapasiteettia.

Jos salasanan palautus sähköpostitse on käytössä, tarkista, että palvelin sallii lähtevät SMTP-yhteydet. Nykyinen sähköpostiasetus käyttää Gmail SMTP:tä, STARTTLS-suojausta ja porttia 587.

Pyydä uudelta palveluntarjoajalta seuraavat tiedot:

- sivuston dokumenttijuuri (usein `public_html` tai `htdocs`).
- PHP-versio;
- tietokantapalvelin, tietokannan nimi, tietokantakäyttäjä, tietokantasalasana;
- phpMyAdminin osoite tietokannan hallintaan.

> Palveluntarjoaja voi lisätä tietokannan nimeen oman etuliitteensä.

## 2. 💡 Valmistele siirto

1. Valitse siirrolle rauhallinen ajankohta ja ilmoita käyttäjille mahdollisesta käyttökatkosta.
2. Älä kirjaa uusia ottelutuloksia äläkä muuta pelaajia tai asetuksia lopullisen varmuuskopioinnin ja siirron aikana.
3. Säilytä vanha InfinityFree-tili, kunnes uusi sivusto on testattu ja hyväksytty.
4. Tallenna sivuston tiedostoista ja tietokantaviennistä erilliset kopiot turvalliseen paikkaan.

Siirron aikana käytössä tulee olla vain yksi aktiivinen asennus. Vanhalle sivustolle lopullisen tietokantaviennin jälkeen tehdyt muutokset eivät siirry automaattisesti uuteen sivustoon.

## 3. 💾 Lataa sivuston tiedostot InfinityFreestä

1. Kirjaudu InfinityFree-hallintapaneeliin.
2. Avaa tiedostonhallinta tai muodosta yhteys FTP-yhteydellä.
3. Etsi sivuston dokumenttijuuri.
4. Lataa **koko** sovellushakemisto alihakemistoineen. Ota mukaan myös tarvittavat piilotiedostot.

Latauksen tulee sisältää muun muassa hakemistot `Autentikointi/`, `assets/`, `components/`, `config/`, `css/`, `database/`, `Evaste/`, `functions/`, `js/`, `sivustot/` ja `vendor/` sekä tiedostot `index.php`, `login.php`, `logout.php` ja `reset.php`.

Älä jätä `vendor/`-hakemistoa pois: se sisältää Composerilla asennetun PHPMailer-riippuvuuden.

> Säilytä `config/config.php` ja `config/mail.php` luottamuksellisina. Ne sisältävät tunnuksia, eikä niitä saa julkaista tai lähettää julkisissa kanavissa.

## 4. 🗄️ Vie käytössä oleva tietokanta

1. Avaa InfinityFree-hallintapaneelista sen tietokannan `phpMyAdmin`, jota sivusto käyttää.
2. Valitse käytössä oleva tietokanta. Sen nimi voi olla esimerkiksi `if0_..._sahlyn_tulospalvelu`.
3. Valitse **Export / Vie**, sen jälkeen **Quick / Nopea** ja tiedostomuodoksi **SQL**. *Suuressa tietokannassa valitse **Custom / Mukautettu** ja sisällytä kaikki taulut sekä niiden tiedot*.
4. Lataa syntyvä `.sql`-tiedosto.
5. Tarkista, ettei tiedosto ole tyhjä.

Viennin tulee sisältää sekä taulujen rakenteet että tietorivit. Tarkista, että mukana ovat esimerkiksi taulut `kayttajat`, `password_reset_tokens`, `pelaajat`, `tiimit`, `kaudet`, `peli`, `peli_tiimi`, `erat`, `maalit` ja `peliasetukset`.

Älä korvaa tätä vientiä ohjeessa annetulla esimerkkirakenteella tai uudella tyhjällä tietokannalla. Käytössä olevan tietokannan vienti säilyttää oikeat käyttäjätilit ja otteluhistorian.

> **Tietosuoja:** SQL-tiedosto sisältää henkilötietoja ja salasanojen tiivisteitä. Säilytä se turvallisesti äläkä julkaise sitä.

## 5. 🗄️ Luo tietokanta uudelle palvelimelle

1. Luo uuden webhotellin hallintapaneelissa uusi `MySQL`-tietokanta.
2. Luo tietokantakäyttäjä tai liitä olemassa oleva käyttäjä tietokantaan.
3. Anna käyttäjälle sovelluksen tarvitsemat oikeudet (yleensä kaikki oikeudet kyseiseen sovellustietokantaan).
4. Kirjaa tarkasti muistiin tietokantapalvelin, tietokannan nimi, käyttäjätunnus ja salasana.
5. Avaa uusi, tyhjä tietokanta `phpMyAdmin`:ssa.

> Käytä täsmälleen palveluntarjoajan ilmoittamaa tietokannan nimeä etuliitteineen.

## 6. 🗄️ Tuo tietokanta uudelle palvelimelle

1. Valitse uusi tietokanta `phpMyAdmin`:ssa.
2. Valitse **Import / Tuo** ja valitse InfinityFreestä ladattu `.sql`-tiedosto.
3. Valitse merkistöksi `utf8mb4` (tai UTF-8), jos käyttöliittymä tarjoaa tämän vaihtoehdon.
4. Käynnistä tuonti ja odota onnistumisilmoitusta.
5. Varmista, että kaikki odotetut taulut näkyvät tietokannassa.

### Jos tuonti viittaa vanhaan tietokannan nimeen

Vientitiedostossa voi olla esimerkiksi seuraavia komentoja:

```sql
CREATE DATABASE `if0_..._sahlyn_tulospalvelu`;
USE `if0_..._sahlyn_tulospalvelu`;
```

Koska uudella palvelimella tietokannan nimi on eri, tuonnin tulee kohdistua phpMyAdminissa valittuun uuteen tietokantaan. Jos SQL-tiedosto yrittää valita vanhan tietokannan, tee vientitiedostosta kopio ja poista tai muuta siitä ainoastaan vanhat `CREATE DATABASE`- ja `USE`-komennot. Valitse sen jälkeen uusi tietokanta phpMyAdminissa ja tuo muokattu tiedosto.

Älä poista taulujen määrittelyjä, indeksejä, viiteavaimia tai tietojen lisäyskomentoja virheen kiertämiseksi. Rakenne käyttää InnoDB-viiteavaimia ja `peli_tiimi`-taulun laskettua saraketta. Jos uusi palvelin ei tue näitä ominaisuuksia, selvitä palveluntarjoajalta MySQL-version yhteensopivuus ennen rakenteen muuttamista.

## 7. 📁 Lataa tiedostot uudelle palvelimelle

1. Avaa uuden palveluntarjoajan tiedostonhallinta tai muodosta yhteys FTP-yhteydellä.
2. Avaa verkkotunnuksen dokumenttijuuri (yleensä `public_html` tai `htdocs`).
3. Lataa koko `Sahlyn-tulospalvelu`-hakemisto sisältöineen.
4. Säilytä tiedostojen ja hakemistojen nimet täsmälleen samoina, myös isot ja pienet kirjaimet. Jotkin palvelimet erottelevat kirjainkoon.

Jos sivusto tulee osoitteeseen `https://example.com/Sahlyn-tulospalvelu/`, hakemistorakenne on esimerkiksi:

```text
document-root/
└── Sahlyn-tulospalvelu/
    ├── index.php
    ├── login.php
    ├── config/
    └── ...
```

Jos sivusto asennetaan suoraan verkkotunnuksen juureen (`https://example.com/`) lataa `Sahlyn-tulospalvelu/`-hakemiston sisältö suoraan dokumenttijuureen. Hakemistorakenne sillä tapauksessa on esimerkiksi:

```text
document-root/
  ├── index.php
  ├── login.php
  ├── config/
  └── ...
```

> Julkisen URL-osoitteen ja sovelluksen perusosoitteen tulee vastata valittua sijaintia.

## 8. ⚙️ Päivitä asetukset

### Tietokanta-asetukset

Avaa `config/config.php` ja korvaa vanhat tietokanta-asetukset uuden palveluntarjoajan tiedoilla:

- tietokantapalvelin;
- tietokannan nimi;
- tietokantakäyttäjä;
- tietokannan salasana;
- sovelluksen perusosoite, jos asetus on käytössä kyseisessä versiossa.

Projektissa tietokantayhteyden muodostava koodi on tiedostossa `database/db.php` ja asetukset ovat tiedostossa `config/config.php`. Noudata nykyistä rakennetta äläkä luo rinnalle toista tietokanta-asetustiedostoa.

Jos `app_base_url` on käytössä, aseta siihen sovelluksen koko julkinen perusosoite ilman kyselyparametreja tai URL-fragmenttia. Esimerkkejä:

- `https://example.com/Sahlyn-tulospalvelu`
- `https://example.com`

Valitse osoite sen mukaan, mihin hakemistoon sovellus ladattiin. Älä jätä esimerkkitunnuksia käyttöön.

### Sähköpostiasetukset

Jos salasanan palautus sähköpostitse on käytössä, tarkista `config/mail.php`:

- SMTP-palvelin ja portti;
- salaus (nykyinen määritys käyttää `STARTTLS`-suojausta portissa `587`);
- SMTP-käyttäjätunnus ja salasana/sovellussalasana;
- lähettäjän sähköpostiosoite ja nimi.

Jotkin palvelimet estävät lähtevät SMTP-yhteydet tai rajoittavat portteja. Jos sähköpostit eivät lähde, ota yhteyttä palveluntarjoajaan tai käytä webhotellin sallimaa SMTP-palvelua. Säilytä SMTP-tunnukset luottamuksellisina.

## 9. 🌐 Ohjaa verkkotunnus uudelle palvelimelle ja ota HTTPS käyttöön

Jos verkkotunnus pysyy samana:

1. Avaa verkkotunnuksen DNS-asetukset verkkotunnusvälittäjän tai `DNS`-palveluntarjoajan hallinnassa.
2. Päivitä tietueet uuden palveluntarjoajan ohjeiden mukaan (yleensä `A`-tietue ja mahdollisesti `www`-tietue tai CNAME).
3. Käytä täsmälleen palveluntarjoajan antamaa IP-osoitetta ja DNS-arvoja. Älä arvaa niitä.
4. Odota DNS-muutosten päivittymistä. Se voi kestää muutamasta minuutista 24–72 tuntiin.
5. Ota SSL-varmenne käyttöön uuden webhotellin hallintapaneelissa.
6. Testaa sivusto `https://`-osoitteella.

Jos uusi palveluntarjoaja tarjoaa väliaikaisen osoitteen, testaa sivusto sillä ennen julkisen verkkotunnuksen DNS-muutosta aina kun mahdollista.

## 10. 🖥️ Testaa uusi sivusto

Tarkista ennen siirron hyväksymistä:

- Kirjautumissivu avautuu HTTP tai HTTPS-yhteydellä;
- Aiempi käyttäjä pystyy kirjautumaan sisään;
- Käyttäjäroolit ja navigointi toimivat;
- Pelaajat ja joukkueet ovat tallella;
- Kaudet ja päättyneet ottelut näkyvät;
- Ottelutiedot, erätulokset ja maalit näkyvät oikein;
- Pelaajatilastot vastaavat vanhan sivuston tietoja;
- Ylläpitäjä pääsee pelaajahallintaan ja asetuksiin;
- Uloskirjautuminen toimii;
- Salasanan palautussähköposti toimii, jos se on määritetty;
- PHP-virheitä tai puuttuvien tiedostojen virheitä ei näy.

Vertaa muutamaa tunnettua ottelutulosta ja pelaajatilastoa vanhaan sivustoon. Älä luo testiotteluita tuotantotietokantaan, ellet aio poistaa niitä testin jälkeen.

> Jos jokin ei toimi, tarkista tietokantatunnukset, sovelluksen URL-osoite, PHP-versio ja -laajennukset, tiedostopolut, tiedostonimien kirjainkoko sekä uuden palvelimen virhelokit.

## 11. 👉 Siirron jälkeen

1. Varmista, että verkkotunnus osoittaa uudelle palvelimelle ja HTTPS toimii (jos se käytössä).
2. Ilmoita käyttäjille uusi osoite, jos se on muuttunut.
3. Säilytä vanha InfinityFree-tili ja varmuuskopiot sovitun varoajan.
4. Varmista, että käyttäjät kirjaavat tietoja vain uuteen asennukseen. Älä käytä kahta tietokantaa rinnakkain.
5. Kun omistaja on hyväksynyt uuden sivuston, vanha webhotellitili voidaan sulkea.
6. Poista väliaikaiset vientitiedostot ja tarpeettomat kopiot turvallisesti. Säilytä seuran tarvitsemat varmuuskopiot.

## 12. 🛠️ Vianmääritys

| Ongelma | Tarkistettavat asiat |
|---|---|
| Tietokantayhteysvirhe | Palvelin, tietokannan nimi, käyttäjätunnus, salasana ja tietokantakäyttäjän oikeudet |
| Tyhjä sivu tai HTTP 500 | PHP-versio, PHP-virheloki, tarvittavat laajennukset ja tiedostojen oikeudet |
| Sivusto avautuu, mutta tiedot puuttuvat | Vietiinkö ja tuotiinko käytössä oleva tietokanta? Osoittaako sovellus uuteen tietokantaan? |
| Tietokannan tuonti epäonnistuu | SQL-tiedoston koko, vanha `USE`-komento, tietokantaversio sekä viiteavainten ja laskettujen sarakkeiden tuki |
| Salasanan palautusviestiä ei lähetetä | `config/mail.php`, SMTP-tunnukset, STARTTLS/portti 587 ja palvelimen SMTP-rajoitukset |
| CSS, JavaScript tai kuvat puuttuvat | Lataussijainti, perusosoite, tiedostopolut ja tiedostonimien kirjainkoko |
| Palautuslinkki osoittaa vanhalle sivustolle | Sovelluksen perusosoite sekä sähköposti-/palautusasetukset |
| Selain näyttää HTTPS-varoituksen | HTTP käytössä, SSL-varmenne ja DNS-asetukset |

## 13. ☑️ Siirron tarkistuslista

- [ ] Uusi webhotelli täyttää PHP/MySQL-vaatimukset;
- [ ] Uusi tietokanta ja tietokantakäyttäjä on luotu;
- [ ] Kaikki sivuston tiedostot on ladattu InfinityFreestä;
- [ ] `vendor/` ja tarvittavat piilotiedostot ovat mukana;
- [ ] Käytössä oleva tietokanta on viety rakenteineen ja tietoineen;
- [ ] Vientitiedosto on tuotu uuteen tietokantaan;
- [ ] Kaikki odotetut tietokantataulut ovat tallella;
- [ ] Sivuston tiedostot on ladattu oikeaan dokumenttijuureen;
- [ ] `config/config.php` on päivitetty;
- [ ] `config/mail.php` on tarkistettu, jos sähköpostia käytetään;
- [ ] DNS-asetukset on päivitetty (tarvittaessa);
- [ ] HTTPS/SSL on otettu käyttöön (tarvittaessa);
- [ ] Kirjautuminen, otteluhistoria, tilastot ja ylläpitotoiminnot on testattu;
- [ ] Salasanan palautussähköposti on testattu, jos se on määritetty;
- [ ] Uusista tiedostoista ja tietokannasta on tallennettu varmuuskopio;
- [ ] Vanha webhotellitili säilytetään, kunnes uusi sivusto on hyväksytty.

---

> **Tärkeää:** Jos sivuston omistaja ei tunne FTP:tä, phpMyAdminia, DNS-asetuksia tai muita tietotekniikka -asioita, pyydä uuden webhotellin asiakastukea tai web-kehittäjää avustamaan. Toimita tiedostot ja tietokantavienti turvallista kanavaa pitkin **VAIN** luotettuihin henkilöihin. Älä lähetä salasanoja samassa sähköpostissa varmuuskopion kanssa.
