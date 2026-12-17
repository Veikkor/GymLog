# GymLog – Treenipäiväkirja

## 1. Esittely

GymLog on PHP:llä ja MySQL-tietokannalla toteutettu verkkopohjainen treenipäiväkirja. Sovelluksen tarkoituksena on helpottaa omien harjoitusten tallentamista ja kehityksen seuraamista.

Sovelluksella voi:
- Luoda uusia treenejä
- Valita treeneihin liikkeitä valmiista liikevalikosta
- Tallentaa jokaisen sarjan painon ja toistomäärän erikseen
- Tarkastella viimeisimpiä treenejä
- Seurata treenattuja lihasryhmiä ja treenimääriä.

## 2. Asennusohje

### Vaatimukset
- Windows-käyttöjärjestelmä
- XAMPP
- Verkkoselain
- Git (jos projekti halutaan kloonata GitHubista)

### Asennus

1. Asenna ja käynnistä XAMPP.
2. Käynnistä XAMPP Control Panelista Apache ja MySQL.
3. Kloonaa projekti GitHubista tai lataa repositorio ZIP-tiedostona.
4. Siirrä projektin kansio XAMPP:n `htdocs`-kansioon.
5. Avaa selaimessa `http://localhost/phpmyadmin`.
6. Luo tietokanta nimeltä `gymlog`.
7. Valitse tietokanta ja tuo `tietokanta/gymlog.sql` Import-toiminnolla.
8. Tarkista tietokantayhteyden asetukset tiedostosta `php/db.php`.
9. Avaa sovellus selaimessa osoitteessa `http://localhost/GymLog/`.

## 3. Käyttöohje

### Uuden treenin lisääminen

1. Kirjoita treenille nimi
2. Valitse treenin päivämäärä
3. Valitse haluamasi liike pudotusvalikosta
4. Paina **Add Workout** lisätäksesi liikkeen treeniin
5. Lisää liikkeelle haluamasi sarjat
6. Syötä jokaiselle sarjalle käytetty paino ja toistomäärä
7. Paina **Save Workout** tallentaaksesi treenin
8. Treenejä voi muokata ja poistaa halutessa

### Treenien ja kehityksen seuraaminen

Dashboard-näkymä näyttää yhteenvetona:
- Tallennettujen treenien kokonaismäärän.
- Tallennettujen sarjojen kokonaismäärän.
- Kuluvan viikon treenimäärän.
- Viimeisimmät treenit.
- Kuluvan kuukauden aikana treenatut lihasryhmät.

## 4. Tietoturva

- Työ on tarkoitettu paikalliseen käyttöön, ainakin toistaiseksi joten sivulla ei ole mitään kirjautumista yms.
- sql-injektio ei ole mahdollista (htmlspecialchars)

## 5. Tekoälyn käyttö

Olen käyttänyt tekoälyä projektissa tukena, assistanttina ja suunniteluapuna. Käytin lähtökohtaisesti työssä ChatGPT:tä

Tekoälyä on käytetty esimerkiksi:
- Työn pohjan suunnitteluun, Ai auttoi minua tekemään työnjärjestyksestä sujuvaa
- Ai auttoi minua rakentamaan ja tekemään tietokannan fiksusti, jotta tietokantahaut olisivat helppoja ja fiksuja, sekä myös esim lihasryhmien ja liikkeiden määrittelemiseen, jotta ei tarvinnut itse kirjoittaa monta sataa riviä samanlaista koodia
- Css-mobiili näkymän rakentaminen. Auttoi hyvien värien, padding ja esim. text-size kanssa.
- Apua tietokantahauissa recent workouts sekä muscle groups osioissa.
- SQL-kyselyiden suunnitteluun ja oikeanlaisuuteen
- Javascript kirjoittamiseen, esim. digitaalinen kello ja add workout toiminnassa
- Kohtien joita en ymmärrä selittämiseen, esim juuri muista töistä mallien ottamisessa
- Ulkoasun suunnitteluun ja tyylittelyyn, esim generoimaan erilaisia kuvia dashboardeista mitä voisi tehdä
- Käytin paljon apuna vanhoja projekteja ja otin niistä mallia, kuten autonvuokraus

## 6. Kehittämisideoita
- Jatkossa tekisin testipäiväkirjaa työn edetessä
- Lisäisin workouts, progress ja setting sivut
- Lisäisin sivulle kuvia, bannereita, iconeita ja muita visuaalisia päivityksiä
- last 1 month, 3 months, 6 months yms tarkennus, eli esim. voisi katsoa viimeisen 3 kuukauden treenit ja mitä niissä treenattu, verrattuna taas vaikka viimeiseen 6 kuukauteen
- Lisätilastoja, kuten päivä streaks, personal bests, yms
- Visuaalinen henkilö jossa näkyy lihakset ja kuinka hyvin treenattu, kuten vaikka rintalihakset punaisella = treenattu hyvin, hauikset harmaana = ei treenattu
- Kirjautuminen sivustolle
- Activity osio, kalenteri jossa vaikka vihreällä näkyy treenatut päivät ja harmaana välipäivät
- Määritellä lisää liikkeitä mitä voi tehdä ja esimerkiksi kertoa lisätiedot liikkeelle, että mitä lihasta jokainen liike tekee.
- Aika-arvion parannus, monta kertaa projektin aikana tapahtui niin, että kun olisi pitänyt alkaa tekemään jotain kohtaa, huomasin että en osaa tehdä sitä, joten jouduin ekana opettelamaan asiaa jopa pari tuntia, ennen kun pystyin tehdä kohdan valmiiksi

**Työ on nyt vasta aika keskeneräinen ja alkeellinen jos verrataan siihen mitä tarkoituksena koko gymlogin pitäisi tehdä. Aion todennäköisesti omalla ajalla jatkaa gymlogin päivittelyä oman jaksamisen ja ajan mukaan**