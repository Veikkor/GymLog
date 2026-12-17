# Tekninen toiminta - GymLog

## Perusidea

    Sovellukseen tallenetaan treenejä, joihin laitetaan tehdyt liikkeet, niissä tehdyt setit, repit ja millä painoilla tehtiin. Aikasempia treenejä voi tarkastella listasta ja katsoa mitä liikkeitä ja esim. millä painoilla niitä on tehty. Sovellus myös kertoo kuinka hyvin mikäkin liike ottaa mihinkin lihakseen. Ohjelma on erityisen hyvä salilla käyville jotka haluavat pitää muistia treeneistänsä ja esim. jos haluaa optimoida treenin jotta saa mahdollisimman hyvin lihakset treenattua.

## Toimintalogiikka:
Toimintalogiikka
    Treenin lisääminen
        1. Käyttäjä avaa GymLogin etusivun.
        2. Käyttäjä valitsee toiminnon, jolla lisätään uusi treeni.
        3. Käyttäjä antaa treenille päivämäärän ja nimen.
        4. Käyttäjä valitsee treeniin haluamansa liikkeet valmiista liikepankista.
        5. Käyttäjä lisää jokaiselle liikkeelle sarjat.
        6. Jokaiselle sarjalle tallennetaan paino ja toistojen määrä.
        7. Käyttäjä tallentaa treenin.
        8. Treeni ja sen tiedot tallentuvat tietokantaan.

    Treenien tarkastelu
        1. Käyttäjä voi avata viimeisimmistä treeneistä haluamansa treenin.
        2. Sovellus hakee tallennetut treenit ja niiden tiedot tietokannasta.
        3. Sovellus näyttää treenin liikkeet, niiden sarjat, painot sekä toistot ja kuinka hyvin mikäkin liike ottaa mihinkin lihakseen.

    Lihasryhmien seuranta
        1. Etusivulla on tilastotaulukko.
        2. Sovellus hakee treeneihin liittyvät liikkeet ja niiden lihasryhmät.
        3. Sovellus laskee, kuinka usein eri lihasryhmiä on harjoiteltu.
        4. Käyttäjä näkee kuinka paljon jokaista lihasryhmää on treenattu verrattuna muihin lihasryhmiin.


## Tietokannan rakenne

Ohjelman tietokannan nimi on **gymlog**. Tietokanta on toteutettu MySQL:llä, ja se sisältää kuusi taulua. Taulujen avulla tallennetaan treenit, niissä tehdyt liikkeet, sarjojen tiedot sekä liikkeisiin liittyvät lihasryhmät ja niiden tehokkuus jokaiseen lihasryhmään kohden.

### 1 treenit

Taulu sisältää käyttäjän tallentamat treenit.

- `id` – Treenin yksilöllinen tunniste (Primary Key).
- `paivamaara` – Treenin päivämäärä.
- `treeni_nimi` – Treenin nimi.

### 2 treenin_liikkeet

Taulu yhdistää treenit ja liikkeet toisiinsa. Sen avulla sama liike voidaan lisätä useaan eri treeniin.

- `id` – Yksilöllinen tunniste.
- `treeni_id` – Viittaus treenit-tauluun.
- `liike_id` – Viittaus liikkeet-tauluun.
- `jarjestys` – Liikkeen järjestys treenin sisällä.

### 3 sarjat

Taulu tallentaa jokaisen treenissä tehdyn sarjan omana tietueenaan.

- `id` – Sarjan yksilöllinen tunniste.
- `treenin_liike_id` – Viittaus treenin_liikkeet-tauluun.
- `sarjanumero` – Sarjan järjestysnumero.
- `paino_kg` – Käytetty paino kilogrammoina.
- `toistot` – Sarjassa tehdyt toistot.

Jokainen sarja liittyy tiettyyn treenin liikkeeseen. Näin saman liikkeen eri sarjojen painot ja toistomäärät voidaan tallentaa erikseen.

### 4 liike_lihasryhmat

Taulu yhdistää liikkeet ja niihin vaikuttavat lihasryhmät. Yhdelle liikkeelle voidaan määrittää useita lihasryhmiä.

- `id` – Yksilöllinen tunniste.
- `liike_id` – Viittaus liikkeet-tauluun.
- `lihasryhma_id` – Viittaus lihasryhmat-tauluun.
- `tier` – Kuvaa liikkeen vaikutusta kyseiseen lihasryhmään (S, A, B, C tai D).

### 5 liikkeet

Taulu sisältää ohjelmassa käytettävien harjoitusliikkeiden nimet.

- `id` – Liikkeen yksilöllinen tunniste.
- `nimi` – Liikkeen nimi. Nimi on yksilöllinen.

### 6 lihasryhmat

Taulu sisältää ohjelmassa seurattavat lihasryhmät.

- `id` – Lihasryhmän yksilöllinen tunniste.
- `nimi` – Lihasryhmän nimi.

### 7 Taulujen väliset yhteydet


Taulujen toimintaketju on seuraava:

1. Treeni tallennetaan `treenit`-tauluun.
2. Treeniin lisätään liikkeitä `treenin_liikkeet`-taulun kautta.
3. Jokaiselle liikkeelle tallennetaan sarjat `sarjat`-tauluun.
4. Liikkeiden lihasryhmät ja niiden tier-arvot löytyvät `liike_lihasryhmat`-taulusta.
5. Liikkeiden ja lihasryhmien perustiedot löytyvät omista tauluistaan.

## Ohjelman rakenne

- **HTML:** Sivujen rakenne ja lomakkeet.
- **CSS:** Sivujen ulkoasu ja tyylittely.
- **PHP:** Tietojen käsittely, tallennus, hakeminen ja poistaminen.
- **MySQL:** Tietojen pysyvä tallentaminen.
- **XAMPP:** Paikallinen palvelinympäristö, jossa ohjelmaa suoritetaan kehityksen aikana.
- **Javascript** Digitaalisen kello ja treenien tallennus toiminta