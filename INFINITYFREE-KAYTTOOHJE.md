# 🌐 InfinityFree-hosting – käyttöohje

Tämä ohje kertoo, miten voit käyttää InfinityFree-hostingpalvelua ja mistä löydät verkkosivustosi tärkeimmät asetukset. Ohje on tarkoitettu tavalliselle käyttäjälle – ohjelmointiosaamista ei tarvita.

## 1. 🔐 Kirjautuminen

1. Avaa [InfinityFree-sivu](https://www.infinityfree.com/).
2. Klikkaa **Login** painike.
3. Kirjaudu sisään alla olevilla tunnuksilla.
4. Valitse oma hosting-tilisi. [Suoralinkki](https://dash.infinityfree.com/accounts/if0_43701574/domains/test-sahly-stats.infinityfree.io) tiliin.

### Kirjautumistiedot

| Tieto | Arvo |
|---|---|
| Käyttäjätunnus (Username) | `KÄYTTÄJÄTUNNUS` |
| Salasana (Password) | `SALASANA` |

> **Huom!** Kirjautumistiedot sekä tunnuksesi InfinityFree hosting- tiliin ovat henkilökohtaisia. Älä jaa niitä ulkopuolisille tai julkaise niitä verkossa. Säilytä tämä ohje turvallisessa paikassa.

## 2. 🖥️ Hallintasivun tärkeimmät osat

Hallintasivuun pääset kirjautumisen jälkeen.

Hosting-tilin hallintasivulta löydät sivuston hallintaan liittyvät työkalut:

- **Control Panel** – hostingin hallintapaneeli.
- **File Manager** – sivuston tiedostojen tarkastelu.
- **MySQL Databases** – tietokannan tiedot ja asetukset.

## 3. 📁 Sivuston tiedostot

1. Avaa hosting-tilisi hallintasivu.
2. Valitse kohta `Files` → `File Manager`.
3. Avaa sivuston verkkokansio `htdocs`.
4. Kansion sisällä ovat sivuston tiedostot ja alikansiot.

> **Tärkeää:** Älä poista, siirrä, nimeä uudelleen tai muokkaa tiedostoja, ellet tiedä tarkalleen, mitä olet tekemässä. Yksittäisen tiedoston muuttaminen voi estää sivustoa toimimasta. Tavalliseen sivuston käyttöön ei tarvitse muokata tiedostoja.

## 4. 🗄️ Tietokanta

Sivusto tallentaa tietoja tietokantaan. Siellä säilytetään esimerkiksi käyttäjiä, pelaajia, joukkueita ja ottelutilastoja.

> **phpMyAdmin** on tietokannan katselu ja hallinta.

Tietokantaan pääset seuraavasti:

1. Avaa hosting-tilisi hallintasivu.
2. Valitse kohta `MySQL Databases`.
3. Klikkaa sivulla oleva linkki `phpMyAdmin`.
4. Tietokanta avautuu uuteen näkymään.

> **Älä muuta tai poista tietokannan tietoja, tauluja tai asetuksia ilman sivuston ylläpitäjän ohjeita.** Virheellinen muutos voi aiheuttaa tietojen katoamisen tai rikkoa sivuston toiminnan. Käytä tietojen muuttamiseen ensisijaisesti sivuston omia toimintoja.

## 5. 💾 Varmuuskopion tekeminen

Varmuuskopio on kopio sivuston tiedostoista ja tietokannan tiedoista. Sen avulla tietoja voidaan palauttaa ongelmatilanteessa.

> **Huom!** InfinityFree ei säilytä ilmaisen hosting-tilin varmuuskopioita puolestasi. Säilytä omat varmuuskopiosi esimerkiksi omalla tietokoneellasi tai turvallisessa pilvipalvelussa.

Varmuuskopioon tarvitaan kaksi osaa:

1. **Sivuston tiedostot:** lataa sivuston verkkokansio `htdocs` omalle tietokoneelle. *Esimerkiksi Download-toiminnolla verkkokansiossa tai FTP-ohjelmalla*.
2. **Tietokanta:** avaa phpMyAdmin, valitse oikea tietokanta, klikkaa **Export**-välilehti ja lataa vientitiedosto.

Tee varmuuskopio säännöllisesti ja **aina** ennen suuria muutoksia. Varmista, että tiedostot ja tietokannan vientitiedosto ovat tallessa.

## 6. 🛠️ Jos sivusto ei toimi

1. Kokeile avata sivusto uudelleen ja päivittää selainikkuna.
2. Tarkista, onko InfinityFree-palvelussa ilmoitettu häiriö. [Linkki](https://status.infinityfree.com/) InfinityFree Status sivuun.
3. Älä poista tai muuta sivuston tiedostoja tai tietokantaa ongelman ratkaisemiseksi.
4. Ota yhteyttä sivuston ylläpitäjään. Kerro, mitä tapahtui (tai mitä havaitu) ja mitä yritit tehdä. Liitä mukaan virheilmoituksen teksti tai kuvakaappaus, jos mahdollista.

## 7. 🛡️ Tietoturva – muista nämä asiat

- Pidä salasanasi salassa. Älä lähetä sitä sähköpostilla tai viesteissä henkilöille, joita et tunne.
- Käytä vahvaa salasanaa, jota et käytä muissa palveluissa.
- Älä anna tuntemattomille pääsyä hosting-tilille.
- Älä muuta tiedostoja, tietokantaa, verkkotunnuksen asetuksia tai SSL-asetuksia ilman selkeitä ohjeita.
- Tee varmuuskopio ennen muutoksia.
- Jos et tiedä, mitä jokin asetus tekee, älä muuta sitä. Kysy ensin sivuston ylläpitäjältä.

## 8. 🔗 Hyödylliset linkit

- Sivustosi osoite [http://sahlytulos.infinityfree.io](http://sahlytulos.infinityfree.io)
- [InfinityFree – kirjautuminen](https://dash.infinityfree.com/)
- [InfinityFree - palvelun tila](https://status.infinityfree.com/)
- [InfinityFree - ohjeet ja yleistuki](https://forum.infinityfree.com/c/documentation/11)
