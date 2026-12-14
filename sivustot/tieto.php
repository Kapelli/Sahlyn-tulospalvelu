<?php

require_once __DIR__ . "/../Evaste/session.php";

?>
<!doctype html>
<html lang="fi">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tietosuojaseloste - Sählykerhon tulospalvelu</title>
    <link rel="stylesheet" href="../css/tieto.css">
    <link rel="icon" type="image/x-icon" href="../assets/favicon/favicon.ico">
</head>
<body>
    <header class="privacy-header">
        <a class="privacy-back" href="../login.php" aria-label="Palaa kirjautumissivulle">&larr; Palaa</a>
        <span class="privacy-brand">SALIBANDY</span>
    </header>

    <main class="privacy-main">
        <article class="privacy-card">
            <header>
                <p class="privacy-kicker">Tietosuojaseloste</p>
                <h1>Sählykerhon tulospalvelu</h1>
                <p>EU:n yleinen tietosuoja-asetus (EU 2016/679)</p>
                <dl class="privacy-dates">
                    <div><dt>Laadittu</dt><dd>13.12.2026</dd></div>
                    <div><dt>Viimeksi päivitetty</dt><dd>13.12.2026</dd></div>
                </dl>
            </header>

            <nav class="privacy-toc" aria-label="Tietosuojaselosteen sisällys">
                <strong>Sisällys</strong>
                <ol>
                    <li><a href="#rekisterinpitäjä">Rekisterinpitäjä</a></li>
                    <li><a href="#rekisterin-nimi">Rekisterin nimi</a></li>
                    <li><a href="#kasittelyn-tarkoitus">Käsittelyn tarkoitus</a></li>
                    <li><a href="#oikeusperuste">Oikeusperuste</a></li>
                    <li><a href="#tietosisalto">Tietosisältö</a></li>
                    <li><a href="#oikeudet">Rekisteröidyn oikeudet</a></li>
                </ol>
            </nav>

            <section id="rekisterinpitäjä">
                <h2>1. Rekisterinpitäjä</h2>
                <p>Rekisterinpitäjä: <strong>[Sählykerhon tai toiminnasta vastaavan tahon nimi]</strong></p>
                <p>Yhteyshenkilö: <strong>[Nimi]</strong></p>
                <p>Sähköpostiosoite: <strong>[Sähköpostiosoite]</strong></p>
            </section>

            <section id="rekisterin-nimi">
                <h2>2. Rekisterin nimi</h2>
                <p>Sählykerhon tulospalvelun henkilö- ja käyttäjätietorekisteri.</p>
            </section>

            <section id="kasittelyn-tarkoitus">
                <h2>3. Henkilötietojen käsittelyn tarkoitus</h2>
                <p>Sählykerhon tulospalvelu on verkkopohjainen järjestelmä, jonka tarkoituksena on ylläpitää ja esittää sählykerhon pelaajien, joukkueiden ja pelattujen erien tilastoja.</p>
                <p>Henkilötietoja käsitellään seuraaviin tarkoituksiin:</p>
                <ul>
                    <li>Pelaajien tunnistaminen tulospalvelussa.</li>
                    <li>Pelaajien henkilökohtaisten maalitilastojen ylläpitäminen.</li>
                    <li>Joukkueiden maali- ja voittotilastojen ylläpitäminen.</li>
                    <li>Aikaisempien pelipäivien ja kausien tilastojen tarkasteleminen.</li>
                    <li>Käyttäjien tunnistaminen ja käyttöoikeuksien hallinta.</li>
                    <li>Pääkäyttäjätilin hallinta ja salasanan palauttaminen.</li>
                    <li>Palvelun tietoturvan ja toiminnan varmistaminen.</li>
                </ul>
                <p>Henkilötietoja ei käytetä markkinointiin, mainontaan tai käyttäjien profilointiin.</p>
            </section>

            <section id="oikeusperuste">
                <h2>4. Henkilötietojen käsittelyn oikeusperuste</h2>
                <p>Henkilötietojen käsittelyn ehdotettuna oikeusperusteena on rekisterinpitäjän oikeutettu etu EU:n yleisen tietosuoja-asetuksen 6 artiklan 1 kohdan f alakohdan mukaisesti.</p>
                <p>Oikeutettu etu perustuu sählykerhon toiminnan järjestämiseen, pelitulosten ylläpitämiseen ja pelaajatilastojen tarjoamiseen kerhon jäsenille.</p>
                <p>Henkilötietojen käsittelyssä noudatetaan tietojen minimoinnin periaatetta. Järjestelmään kerätään ainoastaan palvelun toiminnan kannalta tarpeellisia henkilötietoja.</p>
                <p>Rekisterinpitäjän tulee vahvistaa käsittelyn oikeusperuste ja arvioida oikeutetun edun suhde rekisteröityjen oikeuksiin ennen palvelun käyttöönottoa.</p>
            </section>

            <section id="tietosisalto">
                <h2>5. Rekisterin tietosisältö</h2>
                <h3>Pelaajien tiedot</h3>
                <ul>
                    <li>Nimi tai lempinimi.</li>
                    <li>Henkilökohtaiset maalitilastot.</li>
                    <li>Joukkuejäsenyydet pelipäivittäin.</li>
                    <li>Pelaajaan yhdistettävät peli- ja eräkohtaiset tilastot.</li>
                </ul>
                <h3>Pääkäyttäjän tiedot</h3>
                <ul>
                    <li>Käyttäjätunnus.</li>
                    <li>Sähköpostiosoite.</li>
                    <li>Suojatussa muodossa tallennettu salasana.</li>
                    <li>Käyttöoikeusrooli.</li>
                </ul>
                <h3>Peruskäyttäjien tiedot</h3>
                <p>Peruskäyttäjille ei luoda henkilökohtaisia käyttäjätilejä. Peruskäyttäjät kirjautuvat palveluun yhteisellä salasanalla, jonka avulla he voivat tarkastella tilastoja.</p>
                <h3>Muut tallennettavat tiedot</h3>
                <ul>
                    <li>Pelipäivien päivämäärät.</li>
                    <li>Pelatut erät ja niiden lopputulokset.</li>
                    <li>Joukkueiden kokonaismaalit ja voitetut erät.</li>
                    <li>Kausikohtaiset tilastot.</li>
                </ul>
                <p>Pelaajan ei tarvitse käyttää palvelussa oikeaa nimeään, vaan pelaaja voidaan lisätä järjestelmään myös lempinimellä.</p>
            </section>

            <section>
                <h2>6. Säännönmukaiset tietolähteet</h2>
                <p>Pelaajien henkilötiedot saadaan sählykerhon jäseniltä tai kerhon toiminnasta vastaavalta henkilöltä.</p>
                <p>Pääkäyttäjä lisää pelaajien tiedot järjestelmään ja ylläpitää niitä. Peli- ja maalitilastot muodostuvat pääkäyttäjän kirjaamista pelitapahtumista. Pääkäyttäjätilin tiedot saadaan pääkäyttäjältä.</p>
            </section>

            <section>
                <h2>7. Henkilötietojen luovuttaminen ja vastaanottajat</h2>
                <p>Pelaajien nimet tai lempinimet sekä henkilökohtaiset tilastot ovat kirjautuneiden sählykerhon jäsenten tarkasteltavissa.</p>
                <p>Peruskäyttäjillä on ainoastaan lukuoikeus tilastoihin. Pääkäyttäjällä on oikeus lisätä, muokata ja poistaa järjestelmään tallennettuja tietoja.</p>
                <p>Palvelun sisältämiä henkilötietoja ei ole tarkoitettu julkisesti saataville.</p>
                <p>Henkilötietojen mahdolliset ulkopuoliset käsittelijät, kuten verkkopalvelun ylläpitäjä, palvelintilan tarjoaja ja sähköpostipalvelun tarjoaja, määritellään ennen palvelun käyttöönottoa.</p>
                <p>Ulkoiset henkilötietojen käsittelijät:</p>
            </section>

            <section>
                <h2>8. Tietojen siirtäminen EU:n tai ETA-alueen ulkopuolelle</h2>
                <p>Henkilötietojen tallennus- ja käsittelysijainti: </p>
                <p>Mikäli henkilötietoja siirretään Euroopan unionin tai Euroopan talousalueen ulkopuolelle, siirroissa noudatetaan EU:n yleisen tietosuoja-asetuksen mukaisia vaatimuksia ja asianmukaisia suojatoimia.</p>
            </section>

            <section>
                <h2>9. Henkilötietojen säilytysaika</h2>
                <p>Henkilötietoja säilytetään ainoastaan niin kauan kuin niiden säilyttäminen on palvelun käyttötarkoituksen kannalta tarpeellista.</p>
                <p>Pelaajien nimiä säilytetään lähtökohtaisesti niin kauan kuin pelaajat ovat sählykerhon toiminnassa mukana.</p>
                <p>Kun pelaaja ei enää osallistu kerhon toimintaan, hänen nimensä poistetaan tai anonymisoidaan. Pelaajan aikaisemmat tilastot voidaan säilyttää, mikäli niitä ei enää voida yhdistää tunnistettavissa olevaan henkilöön.</p>
                <p>Pääkäyttäjän henkilötietoja säilytetään niin kauan kuin käyttäjätili on tarpeellinen palvelun hallinnoimiseksi.</p>
                <p>Varmuuskopioiden, mahdollisten lokitietojen ja käytöstä poistettujen käyttäjätilien tarkemmat säilytysajat määritellään ennen palvelun käyttöönottoa.</p>
            </section>

            <section>
                <h2>10. Rekisterin suojaamisen periaatteet</h2>
                <p>Henkilötietoja suojataan teknisillä ja organisatorisilla toimenpiteillä, joiden tarkoituksena on estää tietojen luvaton käyttö, muuttaminen, luovuttaminen ja katoaminen.</p>
                <ul>
                    <li>Salasanalla suojattu pääsy palveluun.</li>
                    <li>Pääkäyttäjän ja peruskäyttäjän käyttöoikeuksien erottaminen toisistaan.</li>
                    <li>Salasanojen tallentaminen turvallisina yksisuuntaisina tiivisteinä.</li>
                    <li>Istuntojen hallinta istuntoevästeiden avulla.</li>
                    <li>Tietokannan suojaaminen luvattomalta käytöltä.</li>
                    <li>Tietokannan salaaminen.</li>
                    <li>Säännöllinen tietojen varmuuskopiointi.</li>
                    <li>Tietojen muokkaus- ja poisto-oikeuksien rajaaminen pääkäyttäjälle.</li>
                </ul>
                <p>Tietoturvatoimenpiteiden toimivuus varmistetaan järjestelmän testauksen yhteydessä.</p>
            </section>

            <section>
                <h2>11. Evästeiden käyttö</h2>
                <p>Tulospalvelussa käytetään palvelun toiminnan kannalta välttämättömiä istuntoevästeitä.</p>
                <p>Istuntoevästeen tarkoituksena on ylläpitää käyttäjän kirjautumistilaa ja varmistaa, että käyttäjällä on oikeus käyttää palvelun sisältöä ja toimintoja.</p>
                <p>Istuntoeväste poistetaan käyttäjän kirjautuessa ulos tai selainistunnon päättyessä. Selaimen asetukset ja istunnon palauttamistoiminnot voivat vaikuttaa evästeen säilymiseen.</p>
                <p>Palvelussa ei käytetä evästeitä mainontaan, markkinointiin tai käyttäjien toiminnan analysointiin.</p>
                <p>Välttämättömien evästeiden käyttö ei edellytä erillistä suostumusta sähköisen viestinnän palveluista annetun lain 917/2014 205 §:n mukaisesti.</p>
            </section>

            <section id="oikeudet">
                <h2>12. Rekisteröidyn oikeudet</h2>
                <p>Rekisteröidyllä on EU:n yleisen tietosuoja-asetuksen mukaisesti seuraavat oikeudet sovellettavien edellytysten täyttyessä:</p>
                <h3>Oikeus saada pääsy tietoihin</h3>
                <p>Rekisteröidyllä on oikeus saada tieto siitä, mitä häntä koskevia henkilötietoja järjestelmään on tallennettu.</p>
                <h3>Oikeus tietojen oikaisemiseen</h3>
                <p>Rekisteröidyllä on oikeus pyytää virheellisten tai puutteellisten henkilötietojen korjaamista.</p>
                <h3>Oikeus tietojen poistamiseen</h3>
                <p>Rekisteröidyllä on oikeus pyytää henkilötietojensa poistamista tietosuoja-asetuksessa määritellyissä tilanteissa.</p>
                <h3>Oikeus käsittelyn rajoittamiseen</h3>
                <p>Rekisteröidyllä on oikeus pyytää henkilötietojensa käsittelyn rajoittamista.</p>
                <h3>Oikeus vastustaa käsittelyä</h3>
                <p>Rekisteröidyllä on oikeus vastustaa henkilötietojensa käsittelyä, jos käsittely perustuu rekisterinpitäjän oikeutettuun etuun.</p>
                <h3>Oikeus siirtää tiedot järjestelmästä toiseen</h3>
                <p>Oikeutta tietojen siirtämiseen sovelletaan tietosuoja-asetuksessa määritellyin edellytyksin.</p>
                <p>Rekisteröity voi käyttää oikeuksiaan ottamalla yhteyttä tässä tietosuojaselosteessa mainittuun rekisterinpitäjään. Pyyntöihin vastataan lähtökohtaisesti kuukauden kuluessa.</p>
            </section>

            <section>
                <h2>13. Oikeus tehdä valitus valvontaviranomaiselle</h2>
                <p>Rekisteröidyllä on oikeus tehdä valitus valvontaviranomaiselle, jos hänen henkilötietojaan käsitellään tietosuojalainsäädännön vastaisesti.</p>
                <p>Suomessa valvontaviranomaisena toimii Tietosuojavaltuutetun toimisto.</p>
                <p><a href="https://tietosuoja.fi" rel="noopener noreferrer">https://tietosuoja.fi</a></p>
            </section>

            <section>
                <h2>14. Automaattinen päätöksenteko ja profilointi</h2>
                <p>Tulospalvelussa ei käytetä henkilötietoihin perustuvaa automaattista päätöksentekoa tai profilointia, jolla olisi käyttäjiin kohdistuvia oikeusvaikutuksia tai vastaavia merkittäviä vaikutuksia.</p>
                <p>Järjestelmän automaattisesti laskemat maali- ja voittotilastot perustuvat pääkäyttäjän kirjaamiin pelitapahtumiin.</p>
            </section>

            <section>
                <h2>15. Tietosuojaselosteen muuttaminen</h2>
                <p>Tietosuojaselostetta päivitetään tarvittaessa, jos järjestelmän toiminnallisuudet, henkilötietojen käsittelytavat tai sovellettava lainsäädäntö muuttuvat.</p>
                <p>Ajantasainen tietosuojaseloste on saatavilla sählykerhon tulospalvelun verkkosivustolla.</p>
            </section>

            <a class="privacy-back-bottom" href="../login.php">Palaa kirjautumiseen</a>
        </article>
    </main>
</body>
</html>