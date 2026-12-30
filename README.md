# Test sincronizare GitHub → cPanel

Aplicație PHP minimă pentru subdomeniul `testapp`. Nu folosește bază de date și nu conține secrete.

## Publicare

1. Creează un repository GitHub privat, de exemplu `testapp-sync-demo`.
2. Încarcă `index.php` în rădăcina repository-ului și fă commit pe `main`.
3. În cPanel → Git Version Control → Create, activează **Clone a Repository** și folosește URL-ul HTTPS al repo-ului GitHub.
4. Alege o cale de repository în afara `public_html`, de exemplu `repositories/testapp-sync-demo`.
5. Pentru ca cPanel să publice fișierele în subdomeniu, repository-ul trebuie să aibă `.cpanel.yml` configurat către document root-ul `testapp`. Calea exactă depinde de setarea subdomeniului în cont.
6. După configurarea deploy-ului, folosește **Update from Remote** apoi **Deploy HEAD Commit** în cPanel.

## Test de sincronizare

Schimbă `$version = 'v1'` în `index.php` în `v2`, fă commit și push în GitHub, apoi rulează **Update from Remote** și **Deploy HEAD Commit** în cPanel. Pagina `testapp` ar trebui să afișeze `v2`.

Nu copia repository-ul direct în rădăcina web înainte de a verifica setările de deploy și calea document root-ului.
